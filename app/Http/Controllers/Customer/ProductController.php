<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category', 'images');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = Category::active()->get();

        return view('customer.products', compact('products', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::active()->where('category_id', $category->id)->with('category', 'images')->paginate(12);
        $categories = Category::active()->get();

        return view('customer.products', compact('products', 'categories', 'category'));
    }

    public function show($slug)
    {
        $product = Product::active()->with('category', 'images', 'variants')->where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->latest()->take(4)->get();

        return view('customer.product-detail', compact('product', 'relatedProducts'));
    }

    public function buyNow(Request $request, $slug)
    {
        $request->validate([
            'color' => 'nullable|string|max:50',
            'size' => 'nullable|string|max:10',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::active()->where('slug', $slug)->firstOrFail();

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $orderNumber = 'AST-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);
        $whatsappNumber = config('services.whatsapp.number', '6281234567890');

        $message = "Halo Admin Artha Store,%0ASaya ingin membeli produk berikut:%0A%0A";
        $message .= "Produk: " . $product->name . "%0A";
        $message .= "SKU: " . $product->sku . "%0A";
        if ($request->color) $message .= "Warna: " . $request->color . "%0A";
        if ($request->size) $message .= "Ukuran: " . $request->size . "%0A";
        $message .= "Jumlah: " . $request->quantity . "%0A";
        $message .= "Harga: Rp" . number_format($product->final_price, 0, ',', '.') . "%0A";
        $message .= "Total: Rp" . number_format($product->final_price * $request->quantity, 0, ',', '.') . "%0A%0A";
        $message .= "Nomor Pesanan: " . $orderNumber . "%0A";
        $message .= "Link Produk: " . url()->current() . "%0A%0AMohon konfirmasi pesanan saya.";

        $url = "https://wa.me/{$whatsappNumber}?text={$message}";

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'customer_name' => Auth::check() ? Auth::user()->name : 'Guest',
            'customer_email' => Auth::check() ? Auth::user()->email : null,
            'customer_phone' => Auth::check() ? Auth::user()->phone : null,
            'customer_whatsapp' => Auth::check() ? Auth::user()->whatsapp : $whatsappNumber,
            'customer_address' => Auth::check() ? Auth::user()->address : null,
            'subtotal' => $product->final_price * $request->quantity,
            'total' => $product->final_price * $request->quantity,
            'status' => 'pending',
            'notes' => 'Draft order via Beli Sekarang',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'color' => $request->color,
            'size' => $request->size,
            'quantity' => $request->quantity,
            'unit_price' => $product->final_price,
            'total_price' => $product->final_price * $request->quantity,
        ]);

        $order->statusHistories()->create([
            'status' => 'pending',
            'notes' => 'Pesanan dibuat via Beli Sekarang',
        ]);

        return redirect()->away($url);
    }
}
