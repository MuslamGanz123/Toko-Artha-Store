<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $newOrders = Order::pending()->count();
        $confirmedOrders = Order::confirmed()->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $completedOrders = Order::completed()->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $awaitingPayment = Order::where('status', 'awaiting_payment')->count();
        $totalSales = Order::completed()->sum('total');

        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalOrders', 'newOrders', 'confirmedOrders',
            'processingOrders', 'shippedOrders', 'completedOrders', 'cancelledOrders',
            'awaitingPayment', 'totalSales', 'recentOrders'
        ));
    }
}
