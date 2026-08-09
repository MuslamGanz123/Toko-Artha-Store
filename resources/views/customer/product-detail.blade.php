@extends('layouts.app')

@section('title', $product->name . ' - Artha Store')
@section('description', Str::limit($product->description, 160))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-10" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-text-secondary hover:text-accent transition-colors duration-200">Home</a></li>
                <li class="text-gray-300">/</li>
                <li><a href="{{ route('products.index') }}" class="text-text-secondary hover:text-accent transition-colors duration-200">Produk</a></li>
                <li class="text-gray-300">/</li>
                <li><a href="{{ route('products.index') }}?category={{ $product->category_id }}" class="text-text-secondary hover:text-accent transition-colors duration-200">{{ $product->category->name ?? 'Kategori' }}</a></li>
                <li class="text-gray-300">/</li>
                <li class="text-text-primary font-medium">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
            <!-- Image Gallery -->
            <div class="space-y-4">
                <div class="aspect-[3/4] bg-gray-50 rounded-2xl overflow-hidden border border-border">
                    <img 
                        id="mainImage" 
                        src="{{ $product->images->firstWhere('is_primary', true) ? asset('storage/' . $product->images->firstWhere('is_primary', true)->image_path) : ($product->images->first() ? asset('storage/' . $product->images->first()->image_path) : asset('images/placeholder.jpg')) }}" 
                        alt="{{ $product->name }}" 
                        class="w-full h-full object-cover"
                        onerror="this.src='{{ asset('images/placeholder.jpg') }}'; this.onerror=null;"
                    >
                </div>
                @if($product->images->count() > 1)
                    <div class="flex space-x-3 overflow-x-auto pb-2">
                        @foreach($product->images as $image)
                            <button 
                                onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'"
                                class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 border-transparent hover:border-accent transition-all duration-200 focus:border-accent focus:outline-none"
                            >
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/placeholder.jpg') }}'; this.onerror=null;">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="space-y-8">
                <div>
                    <p class="text-xs text-accent uppercase tracking-widest mb-3 font-semibold">{{ $product->category->name ?? 'Fashion' }}</p>
                    <h1 class="font-serif text-3xl md:text-4xl font-bold text-text-primary mb-3 leading-tight">{{ $product->name }}</h1>
                    <p class="text-sm text-text-secondary">SKU: {{ $product->sku }}</p>
                </div>

                <div class="flex items-baseline space-x-4">
                    <span class="text-4xl font-bold text-text-primary">
                        Rp{{ number_format($product->final_price, 0, ',', '.') }}
                    </span>
                    @if($product->discount_price)
                        <span class="text-xl text-gray-400 line-through">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <span class="bg-red-50 text-red-600 text-sm font-bold px-3 py-1 rounded-full">
                            Hemat {{ $product->discount_percent }}%
                        </span>
                    @endif
                </div>

                <!-- Color Selection -->
                @php
                    $colors = $product->variants->pluck('color')->filter()->unique();
                @endphp
                @if($colors->count() > 0)
                    <div>
                        <label class="block text-sm font-semibold text-text-primary mb-3">Warna</label>
                        <div class="flex flex-wrap gap-2" id="color-options">
                            @foreach($colors as $index => $color)
                                <button 
                                    type="button" 
                                    onclick="selectColor(this, '{{ $color }}')"
                                    class="color-option px-5 py-2.5 border rounded-xl text-sm font-medium transition-all duration-200 {{ $index === 0 ? 'border-primary bg-primary text-white' : 'border-border text-text-primary hover:border-primary' }}"
                                    data-color="{{ $color }}"
                                >
                                    {{ $color }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" id="selectedColor" value="{{ $colors->first() }}">
                    </div>
                @endif

                <!-- Size Selection -->
                @php
                    $sizes = $product->variants->pluck('size')->filter()->unique();
                @endphp
                @if($sizes->count() > 0)
                    <div>
                        <label class="block text-sm font-semibold text-text-primary mb-3">Ukuran</label>
                        <div class="flex flex-wrap gap-2" id="size-options">
                            @foreach($sizes as $index => $size)
                                <button 
                                    type="button" 
                                    onclick="selectSize(this, '{{ $size }}')"
                                    class="size-option px-5 py-2.5 border rounded-xl text-sm font-medium transition-all duration-200 {{ $index === 0 ? 'border-primary bg-primary text-white' : 'border-border text-text-primary hover:border-primary' }}"
                                    data-size="{{ $size }}"
                                >
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" id="selectedSize" value="{{ $sizes->first() }}">
                    </div>
                @endif

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-semibold text-text-primary mb-3">Jumlah</label>
                    <div class="flex items-center space-x-4">
                        <button type="button" onclick="decrementQty()" class="w-12 h-12 flex items-center justify-center border border-border rounded-xl hover:bg-gray-50 transition-colors duration-200 text-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                            </svg>
                        </button>
                        <input 
                            type="number" 
                            id="quantity" 
                            value="1" 
                            min="1" 
                            max="{{ $product->stock }}" 
                            class="w-20 text-center border border-border rounded-xl py-3 text-sm font-semibold focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
                        >
                        <button type="button" onclick="incrementQty()" class="w-12 h-12 flex items-center justify-center border border-border rounded-xl hover:bg-gray-50 transition-colors duration-200 text-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-text-secondary mt-2">Stok tersedia: {{ $product->stock }}</p>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <form action="{{ route('products.buy-now', $product->slug) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="color" id="buyNowColor" value="{{ $colors->first() ?? '' }}">
                        <input type="hidden" name="size" id="buyNowSize" value="{{ $sizes->first() ?? '' }}">
                        <input type="hidden" name="quantity" id="buyNowQty" value="1">
                        <button 
                            type="submit" 
                            class="w-full btn-accent !py-4 text-base flex items-center justify-center"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Beli Sekarang
                        </button>
                    </form>
                </div>

                <a 
                    href="https://wa.me/6281234567890?text=Halo%20Admin%20Artha%20Store,%20saya%20ingin%20bertanya%20tentang%20produk%20{{ urlencode($product->name) }}" 
                    target="_blank"
                    class="flex items-center justify-center gap-2 w-full bg-green-600 text-white py-4 rounded-xl font-semibold hover:bg-green-700 transition-colors duration-300"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.52-.075-.149-.669-1.612-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.29.173-1.414z"/>
                    </svg>
                    Chat Admin
                </a>

                <!-- Stock Info -->
                <div class="border-t border-border pt-6 space-y-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-accent mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-text-primary">Stok Tersedia</p>
                            <p class="text-sm text-text-secondary">{{ $product->stock > 0 ? 'Produk tersedia untuk dibeli' : 'Stok habis' }}</p>
                        </div>
                    </div>
                    @if($product->material)
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-accent mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-text-primary">Bahan</p>
                                <p class="text-sm text-text-secondary">{{ $product->material }}</p>
                            </div>
                        </div>
                    @endif
                    @if($product->shipping_info)
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-accent mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-text-primary">Info Pengiriman</p>
                                <p class="text-sm text-text-secondary">{{ $product->shipping_info }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div class="border-t border-border pt-6">
                    <h3 class="font-serif text-xl font-semibold text-text-primary mb-4">Deskripsi Produk</h3>
                    <p class="text-text-secondary leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                </div>

                @if($product->size_guide)
                    <div class="border-t border-border pt-4">
                        <button onclick="alert('Panduan Ukuran: {{ $product->size_guide }}')" class="text-sm text-accent font-semibold hover:text-accent-dark transition-colors duration-200 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Lihat Panduan Ukuran
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <section class="mt-20 pt-8 border-t border-border">
                <div class="flex justify-between items-end mb-10">
                    <div>
                        <span class="text-accent text-sm font-semibold tracking-wider uppercase">Rekomendasi</span>
                        <h2 class="section-title mt-2">Produk Terkait</h2>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    @foreach($relatedProducts as $related)
                        @include('partials.product-card', ['product' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    function selectColor(btn, color) {
        document.querySelectorAll('.color-option').forEach(b => {
            b.classList.remove('border-primary', 'bg-primary', 'text-white');
            b.classList.add('border-border', 'text-text-primary');
        });
        btn.classList.remove('border-border', 'text-text-primary');
        btn.classList.add('border-primary', 'bg-primary', 'text-white');
        document.getElementById('selectedColor').value = color;
        document.getElementById('buyNowColor').value = color;
    }

    function selectSize(btn, size) {
        document.querySelectorAll('.size-option').forEach(b => {
            b.classList.remove('border-primary', 'bg-primary', 'text-white');
            b.classList.add('border-border', 'text-text-primary');
        });
        btn.classList.remove('border-border', 'text-text-primary');
        btn.classList.add('border-primary', 'bg-primary', 'text-white');
        document.getElementById('selectedSize').value = size;
        document.getElementById('buyNowSize').value = size;
    }

    function incrementQty() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.max) || 999;
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
        document.getElementById('buyNowQty').value = input.value;
    }

    function decrementQty() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
        document.getElementById('buyNowQty').value = input.value;
    }

    function addToCart(productId) {
        const color = document.getElementById('selectedColor')?.value || '';
        const size = document.getElementById('selectedSize')?.value || '';
        const quantity = document.getElementById('quantity').value;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("cart.add") }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="product_id" value="${productId}">
            <input type="hidden" name="color" value="${color}">
            <input type="hidden" name="size" value="${size}">
            <input type="hidden" name="quantity" value="${quantity}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endpush
