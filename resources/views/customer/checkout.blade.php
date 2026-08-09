@extends('layouts.app')

@section('title', 'Checkout - Artha Store')
@section('description', 'Checkout pesanan Anda di Artha Store')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-10">
            <h1 class="section-title">Checkout</h1>
            <p class="text-text-secondary mt-2">Selesaikan pesanan Anda</p>
        </div>

        <div class="bg-white rounded-2xl border border-border p-6 md:p-10 mb-8">
            <div class="text-center mb-10">
                <p class="text-sm text-text-secondary mb-2">Nomor Pesanan</p>
                <p class="text-3xl font-serif font-bold text-text-primary">{{ $orderNumber }}</p>
            </div>

            <div class="border-t border-border pt-8">
                <h3 class="font-serif text-xl font-bold text-text-primary mb-6">Ringkasan Pesanan</h3>
                <div class="space-y-6">
                    @foreach($cartItems as $item)
                        <div class="flex items-center justify-between py-4 border-b border-border last:border-b-0">
                            <div class="flex items-center space-x-4">
                                @php
                                    $primaryImage = $item['product']->images->firstWhere('is_primary', true) ?? $item['product']->images->first();
                                    $imagePath = $primaryImage ? asset('storage/' . $primaryImage->image_path) : asset('images/placeholder.jpg');
                                @endphp
                                <div class="w-16 h-16 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 border border-border">
                                    <img 
                                        src="{{ $imagePath }}" 
                                        alt="{{ $item['product']->name }}" 
                                        class="w-full h-full object-cover"
                                        onerror="this.src='{{ asset('images/placeholder.jpg') }}'; this.onerror=null;"
                                    >
                                </div>
                                <div>
                                    <p class="font-semibold text-text-primary text-sm">{{ $item['product']->name }}</p>
                                    <p class="text-xs text-text-secondary mt-1">
                                        @if($item['color']) Warna: {{ $item['color'] }} @endif
                                        @if($item['size']) &middot; Ukuran: {{ $item['size'] }} @endif
                                        &middot; {{ $item['quantity'] }} pcs
                                    </p>
                                </div>
                            </div>
                            <p class="font-semibold text-text-primary">Rp{{ number_format($item['product']->final_price * $item['quantity'], 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 pt-6 border-t border-border space-y-3">
                    <div class="flex justify-between text-text-secondary">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-text-secondary">
                        <span>Ongkir</span>
                        <span class="text-green-600 font-medium">Gratis</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-text-primary pt-3 border-t border-border">
                        <span>Total</span>
                        <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border p-6 md:p-10">
            <h3 class="font-serif text-xl font-bold text-text-primary mb-6">Informasi Customer</h3>
            <div class="space-y-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-accent mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-text-primary">Nama</p>
                        <p class="text-sm text-text-secondary">{{ $customerInfo['name'] ?? Auth::user()->name ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-accent mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-text-primary">Email</p>
                        <p class="text-sm text-text-secondary">{{ $customerInfo['email'] ?? Auth::user()->email ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-accent mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-text-primary">WhatsApp</p>
                        <p class="text-sm text-text-secondary">{{ $customerInfo['whatsapp'] ?? Auth::user()->whatsapp ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('cart.index') }}" class="text-text-secondary hover:text-accent font-medium transition-colors duration-200">
                &larr; Kembali ke Keranjang
            </a>
        </div>
    </div>
@endsection
