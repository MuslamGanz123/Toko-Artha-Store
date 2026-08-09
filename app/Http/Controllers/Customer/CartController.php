<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $productIds = array_unique(array_map(fn($item) => $item['product_id'], $cart));
        $products = Product::active()->whereIn('id', $productIds)->get();
        
        $cartItems = [];
        $total = 0;
        foreach ($cart as $key => $item) {
            $product = $products->firstWhere('id', $item['product_id']);
            if ($product) {
                $subtotal = $product->final_price * $item['quantity'];
                $total += $subtotal;
                $cartItems[] = [
                    'key' => $key,
                    'product' => $product,
                    'color' => $item['color'] ?? null,
                    'size' => $item['size'] ?? null,
                    'quantity' => $item['quantity'],
                ];
            }
        }

        return view('customer.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color' => 'nullable|string|max:50',
            'size' => 'nullable|string|max:10',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = session('cart', []);

        $key = $product->id . '_' . ($request->color ?? 'none') . '_' . ($request->size ?? 'none');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'color' => $request->color,
                'size' => $request->size,
                'quantity' => $request->quantity,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function remove(Request $request)
    {
        $cart = session('cart', []);
        $key = $request->key;

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);
        $key = $request->key;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Keranjang diperbarui.');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $products = Product::active()->whereIn('id', array_keys(array_map(fn($item) => $item['product_id'], $cart)))->get();
        
        $cartItems = [];
        $total = 0;
        foreach ($products as $product) {
            foreach ($cart as $key => $item) {
                if ($item['product_id'] == $product->id) {
                    $itemTotal = $product->final_price * $item['quantity'];
                    $total += $itemTotal;
                    $cartItems[] = [
                        'key' => $key,
                        'product' => $product,
                        'color' => $item['color'] ?? null,
                        'size' => $item['size'] ?? null,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->final_price,
                        'total' => $itemTotal,
                    ];
                }
            }
        }

        $orderNumber = 'AST-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);
        $whatsappNumber = config('services.whatsapp.number', '6281234567890');

        $message = "Halo Admin Artha Store,%0ASaya ingin melakukan pemesanan:%0A%0A";
        foreach ($cartItems as $index => $item) {
            $message .= ($index + 1) . ". " . $item['product']->name . "%0A";
            if ($item['color']) $message .= "   Warna: " . $item['color'] . "%0A";
            if ($item['size']) $message .= "   Ukuran: " . $item['size'] . "%0A";
            $message .= "   Jumlah: " . $item['quantity'] . "%0A";
            $message .= "   Harga: Rp" . number_format($item['unit_price'], 0, ',', '.') . "%0A%0A";
        }
        $message .= "Total: Rp" . number_format($total, 0, ',', '.') . "%0A";
        $message .= "Order: " . $orderNumber . "%0A%0AMohon konfirmasi pesanan saya.";

        $url = "https://wa.me/{$whatsappNumber}?text={$message}";

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'customer_name' => Auth::check() ? Auth::user()->name : 'Guest',
            'customer_email' => Auth::check() ? Auth::user()->email : null,
            'customer_phone' => Auth::check() ? Auth::user()->phone : null,
            'customer_whatsapp' => Auth::check() ? Auth::user()->whatsapp : $whatsappNumber,
            'customer_address' => Auth::check() ? Auth::user()->address : null,
            'subtotal' => $total,
            'total' => $total,
            'status' => 'pending',
            'notes' => 'Draft order via WhatsApp checkout',
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'product_sku' => $item['product']->sku,
                'color' => $item['color'],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total'],
            ]);
        }

        $order->statusHistories()->create([
            'status' => 'pending',
            'notes' => 'Pesanan dibuat via WhatsApp checkout',
        ]);

        session()->forget('cart');

        return view('customer.checkout', compact('cartItems', 'total', 'orderNumber', 'url'));
    }
}
