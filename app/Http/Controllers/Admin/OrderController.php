<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'statusHistories', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,awaiting_payment,processing,shipped,completed,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        $order->update([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        if ($request->status === 'confirmed' && !$order->confirmed_at) {
            $order->update(['confirmed_at' => now()]);
        }
        if ($request->status === 'shipped' && !$order->shipped_at) {
            $order->update(['shipped_at' => now()]);
        }
        if ($request->status === 'completed' && !$order->completed_at) {
            $order->update(['completed_at' => now()]);
        }

        $order->statusHistories()->create([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function contactCustomer(Order $order)
    {
        $message = "Halo Kak, ini Admin Artha Store 👋%0A%0AKami ingin mengonfirmasi pesanan {$order->order_number}.%0A";
        $message .= "Produk: {$order->items->first()->product_name}%0A";
        if ($order->items->first()->color) {
            $message .= "Warna: {$order->items->first()->color}%0A";
        }
        if ($order->items->first()->size) {
            $message .= "Ukuran: {$order->items->first()->size}%0A";
        }
        $message .= "Jumlah: {$order->items->first()->quantity}%0A";
        $message .= "Total: Rp" . number_format($order->total, 0, ',', '.') . "%0A%0AApakah pesanannya sudah benar?";

        $url = "https://wa.me/{$order->customer_whatsapp}?text={$message}";

        return redirect()->away($url);
    }
}
