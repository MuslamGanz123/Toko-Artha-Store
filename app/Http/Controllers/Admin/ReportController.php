<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '7days');
        $startDate = $this->getStartDate($period);
        $endDate = Carbon::now();

        $sales = Order::completed()->whereBetween('created_at', [$startDate, $endDate])->get();
        $totalSales = $sales->sum('total');
        $totalOrders = $sales->count();

        $dailySales = Order::completed()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = OrderItem::select('product_id', 'product_name', \DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])->where('status', 'completed');
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();

        $statusCounts = Order::select('status', \DB::raw('COUNT(*) as count'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get();

        return view('admin.reports.index', compact('totalSales', 'totalOrders', 'dailySales', 'topProducts', 'statusCounts', 'period'));
    }

    private function getStartDate(string $period): Carbon
    {
        return match ($period) {
            'today' => Carbon::today(),
            '7days' => Carbon::now()->subDays(7),
            '30days' => Carbon::now()->subDays(30),
            'this_month' => Carbon::now()->startOfMonth(),
            default => Carbon::now()->subDays(7),
        };
    }
}
