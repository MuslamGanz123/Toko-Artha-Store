@extends('layouts.app')

@section('title', 'Pesanan Saya - Artha Store')
@section('description', 'Riwayat pesanan Anda di Artha Store')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-10">
            <h1 class="section-title">Pesanan Saya</h1>
            <p class="text-text-secondary mt-2">Lihat riwayat dan status pesanan Anda</p>
        </div>

        <div class="bg-white rounded-2xl border border-border overflow-hidden">
            @if($orders->count() > 0)
                <div class="divide-y divide-border">
                    @foreach($orders as $order)
                        <div class="p-6 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <a href="{{ route('account.orders.show', $order->order_number) }}" class="font-semibold text-text-primary hover:text-accent transition-colors duration-200">
                                        {{ $order->order_number }}
                                    </a>
                                    <p class="text-sm text-text-secondary mt-1">
                                        {{ $order->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="font-semibold text-text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
                                    @php
                                        $ordersStatusColors = [
                                            'pending' => 'bg-yellow-50 text-yellow-700',
                                            'confirmed' => 'bg-blue-50 text-blue-700',
                                            'completed' => 'bg-green-50 text-green-700',
                                            'cancelled' => 'bg-red-50 text-red-700',
                                        ];
                                    @endphp
                                    <span class="inline-block mt-1 px-2.5 py-1 text-xs font-semibold rounded-full {{ $ordersStatusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <p class="text-sm text-text-secondary">
                                    {{ $order->items->count() }} item
                                </p>
                                <a href="{{ route('account.orders.show', $order->order_number) }}" class="text-sm text-accent hover:text-accent-dark font-medium transition-colors duration-200">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-6 border-t border-border">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <p class="text-text-secondary text-lg mb-6">Belum ada pesanan.</p>
                    <a href="{{ route('products.index') }}" class="btn-primary">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
