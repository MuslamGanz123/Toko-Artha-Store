@extends('layouts.app')

@section('title', 'Keranjang Belanja - Artha Store')
@section('description', 'Keranjang belanja Anda di Artha Store')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-10">
            <h1 class="section-title">Keranjang Belanja</h1>
            <p class="text-text-secondary mt-2">Kelola item pilihanmu sebelum checkout</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @php $total = 0; @endphp
                    @foreach($cartItems as $item)
                        @php
                            $subtotal = $item['product']->final_price * $item['quantity'];
                            $total += $subtotal;
                            $key = $item['product']->id . '_' . ($item['color'] ?? 'none') . '_' . ($item['size'] ?? 'none');
                            $primaryImage = $item['product']->images->firstWhere('is_primary', true) ?? $item['product']->images->first();
                            $imagePath = $primaryImage ? asset('storage/' . $primaryImage->image_path) : asset('images/placeholder.jpg');
                        @endphp
                        <div class="bg-white rounded-2xl border border-border p-4 md:p-6 hover:shadow-md transition-shadow duration-300">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <div class="w-full sm:w-24 h-48 sm:h-24 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 border border-border">
                                    <img 
                                        src="{{ $imagePath }}" 
                                        alt="{{ $item['product']->name }}" 
                                        class="w-full h-full object-cover"
                                        onerror="this.src='{{ asset('images/placeholder.jpg') }}'; this.onerror=null;"
                                    >
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="font-semibold text-text-primary hover:text-accent transition-colors">
                                                <a href="{{ route('products.show', $item['product']->slug) }}">{{ $item['product']->name }}</a>
                                            </h3>
                                            <p class="text-sm text-text-secondary mt-1">
                                                @if($item['color'])
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 text-xs font-medium mr-1">{{ $item['color'] }}</span>
                                                @endif
                                                @if($item['size'])
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 text-xs font-medium">{{ $item['size'] }}</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-text-secondary mt-1">SKU: {{ $item['product']->sku }}</p>
                                        </div>
                                        <form action="{{ route('cart.remove') }}" method="POST" class="flex-shrink-0">
                                            @csrf
                                            <input type="hidden" name="key" value="{{ $key }}">
                                            <button type="submit" class="text-text-secondary hover:text-red-500 transition-colors p-1" onclick="return confirm('Hapus produk dari keranjang?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mt-4 gap-4">
                                        <div class="flex items-center space-x-3">
                                            <button type="button" onclick="updateQty('{{ $key }}', {{ $item['quantity'] - 1 }})" class="w-9 h-9 flex items-center justify-center border border-border rounded-lg hover:bg-gray-50 transition-colors">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                </svg>
                                            </button>
                                            <span class="w-8 text-center text-sm font-semibold">{{ $item['quantity'] }}</span>
                                            <button type="button" onclick="updateQty('{{ $key }}', {{ $item['quantity'] + 1 }})" class="w-9 h-9 flex items-center justify-center border border-border rounded-lg hover:bg-gray-50 transition-colors">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-text-secondary">Subtotal</p>
                                            <p class="text-lg font-bold text-text-primary">Rp{{ number_format($subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Cart Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-border p-6 sticky top-24">
                        <h3 class="font-serif text-xl font-bold text-text-primary mb-6">Ringkasan</h3>
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-text-secondary">
                                <span>Subtotal</span>
                                <span class="font-medium text-text-primary">Rp{{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-text-secondary">
                                <span>Ongkir</span>
                                <span class="text-green-600 font-medium">Gratis</span>
                            </div>
                            <div class="border-t border-border pt-3 flex justify-between text-lg font-bold text-text-primary">
                                <span>Total</span>
                                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('cart.checkout') }}" class="block w-full btn-accent text-center mb-3">
                            Checkout via WhatsApp
                        </a>
                        <a href="{{ route('products.index') }}" class="block w-full text-center text-text-secondary hover:text-accent py-2 font-medium transition-colors duration-200">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-20">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <p class="text-text-secondary text-lg mb-6">Keranjang belanja Anda masih kosong.</p>
                <a href="{{ route('products.index') }}" class="btn-primary">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    function updateQty(key, quantity) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("cart.update") }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="key" value="${key}">
            <input type="hidden" name="quantity" value="${quantity}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endpush
