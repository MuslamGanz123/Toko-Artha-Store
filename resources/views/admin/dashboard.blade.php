@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-border p-5 md:p-6 hover:shadow-md transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-xl bg-gray-100 text-gray-900 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs md:text-sm text-text-secondary">Total Produk</p>
                    <p class="text-xl md:text-2xl font-bold text-text-primary">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-border p-5 md:p-6 hover:shadow-md transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs md:text-sm text-text-secondary">Total Pesanan</p>
                    <p class="text-xl md:text-2xl font-bold text-text-primary">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-border p-5 md:p-6 hover:shadow-md transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-xl bg-yellow-50 text-yellow-600 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs md:text-sm text-text-secondary">Pesanan Baru</p>
                    <p class="text-xl md:text-2xl font-bold text-text-primary">{{ $newOrders }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-border p-5 md:p-6 hover:shadow-md transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-xl bg-accent-light text-accent-dark mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs md:text-sm text-text-secondary">Menunggu Konfirmasi</p>
                    <p class="text-xl md:text-2xl font-bold text-text-primary">{{ $newOrders }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-border overflow-hidden">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-serif font-bold text-text-primary">Pesanan Terbaru</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-text-secondary uppercase tracking-wider">No. Pesanan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-text-secondary uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-text-secondary uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-text-secondary uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-text-secondary uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-border">
                        @forelse($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-text-primary">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-text-secondary">{{ $order->customer_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-text-secondary">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-50 text-yellow-700',
                                        'confirmed' => 'bg-blue-50 text-blue-700',
                                        'awaiting_payment' => 'bg-orange-50 text-orange-700',
                                        'processing' => 'bg-orange-50 text-orange-700',
                                        'shipped' => 'bg-purple-50 text-purple-700',
                                        'completed' => 'bg-green-50 text-green-700',
                                        'cancelled' => 'bg-red-50 text-red-700',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-text-secondary">Belum ada pesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sales Chart Placeholder -->
        <div class="bg-white rounded-2xl border border-border p-6">
            <h3 class="text-lg font-serif font-bold text-text-primary mb-6">Ringkasan Penjualan</h3>
            <div class="space-y-6">
                <div>
                    <div class="flex justify-between items-baseline mb-2">
                        <span class="text-sm text-text-secondary">Total Penjualan</span>
                        <span class="text-2xl font-bold text-text-primary">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-accent h-2 rounded-full" style="width: {{ min(100, ($totalSales / 10000000) * 100) }}%"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <p class="text-2xl font-bold text-text-primary">{{ $totalOrders }}</p>
                        <p class="text-xs text-text-secondary mt-1">Total Pesanan</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <p class="text-2xl font-bold text-text-primary">{{ $totalProducts }}</p>
                        <p class="text-xs text-text-secondary mt-1">Total Produk</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
