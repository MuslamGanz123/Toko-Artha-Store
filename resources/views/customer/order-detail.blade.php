@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number . ' - Artha Store')
@section('description', 'Detail pesanan ' . $order->order_number . ' di Artha Store')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Detail Pesanan</h1>
            <a href="{{ route('account.orders') }}" class="text-gray-600 hover:text-gray-900 font-medium text-sm">
                &larr; Kembali ke Daftar Pesanan
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Header -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500">Nomor Pesanan</p>
                            <p class="text-xl font-bold text-gray-900">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <span class="inline-block px-3 py-1 text-sm font-medium rounded-full
                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $order->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Tanggal Pesanan</p>
                            <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Total</p>
                            <p class="font-medium text-gray-900">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Nama</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Email</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Telepon</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_phone ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">WhatsApp</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_whatsapp ?? '-' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-gray-500">Alamat</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_address ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                                <div class="flex items-center space-x-4">
                                    @php
                                        $product = $item->product;
                                        $primaryImage = $product ? ($product->images->firstWhere('is_primary', true) ?? $product->images->first()) : null;
                                        $imagePath = $primaryImage ? asset('storage/' . $primaryImage->image_path) : asset('images/placeholder.jpg');
                                    @endphp
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                        <img 
                                            src="{{ $imagePath }}" 
                                            alt="{{ $item->product_name }}" 
                                            class="w-full h-full object-cover"
                                            onerror="this.src='{{ asset('images/placeholder.jpg') }}'; this.onerror=null;"
                                        >
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                                        <p class="text-xs text-gray-500">
                                            @if($item->color) Warna: {{ $item->color }} @endif
                                            @if($item->size) Ukuran: {{ $item->size }} @endif
                                            &times; {{ $item->quantity }}
                                        </p>
                                        <p class="text-xs text-gray-400">SKU: {{ $item->product_sku }}</p>
                                    </div>
                                </div>
                                <p class="font-semibold text-gray-900 text-sm">
                                    Rp{{ number_format($item->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <div class="flex justify-between items-center text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Status Timeline -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pesanan</h3>
                    <div class="space-y-4">
                        @foreach($order->statusHistories as $history)
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-3 h-3 rounded-full bg-gray-900"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 capitalize">{{ $history->status }}</p>
                                    <p class="text-xs text-gray-500">{{ $history->created_at->format('d M Y H:i') }}</p>
                                    @if($history->notes)
                                        <p class="text-xs text-gray-400 mt-1">{{ $history->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($order->notes)
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500">Catatan</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
