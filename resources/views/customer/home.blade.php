@extends('layouts.app')

@section('title', 'Artha Store - Toko Fashion Online')
@section('description', 'Artha Store - Toko fashion online yang menyediakan berbagai pilihan pakaian trendi dan berkualitas')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-light to-primary"></div>
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
                <rect width="100" height="100" fill="url(#grid)"/>
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20">
            <div class="max-w-3xl">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 border border-white/20 text-accent text-xs font-semibold tracking-wider uppercase mb-6 animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-accent mr-2 animate-pulse"></span>
                    Koleksi Baru 2026
                </div>
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight animate-slide-up" style="animation-delay: 0.1s">
                    Temukan Gaya <br>
                    <span class="text-accent">Terbaikmu</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-xl leading-relaxed animate-slide-up" style="animation-delay: 0.2s">
                    Eksplorasi koleksi fashion terbaru yang dirancang untuk menghadirkan percaya diri dan keanggunan dalam setiap momen.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 animate-slide-up" style="animation-delay: 0.3s">
                    <a href="{{ route('products.index') }}" class="btn-accent !px-8 !py-4 text-base">
                        Belanja Sekarang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="#categories" class="inline-flex items-center justify-center px-8 py-4 border border-white/30 text-white text-base font-semibold rounded-lg transition-all duration-300 hover:bg-white/10 hover:border-white/50">
                        Lihat Kategori
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#faf9f6"/>
            </svg>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-20 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title mb-4">Kategori Produk</h2>
                <p class="section-subtitle">Jelajahi koleksi kami yang telah dikurasi dengan cinta</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="group relative aspect-[3/4] rounded-2xl overflow-hidden bg-gray-100 card-hover">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-white font-serif text-xl font-semibold">{{ $category->name }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
        <section class="py-20 bg-surface">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                    <div>
                        <span class="text-accent text-sm font-semibold tracking-wider uppercase">Pilihan Terbaik</span>
                        <h2 class="section-title mt-2">Produk Unggulan</h2>
                    </div>
                    <a href="{{ route('products.index') }}?featured=1" class="group flex items-center text-sm font-semibold text-text-primary hover:text-accent transition-colors duration-200">
                        Lihat Semua
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($featuredProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Bestseller Products -->
    @if($bestsellerProducts->count() > 0)
        <section class="py-20 bg-background">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                    <div>
                        <span class="text-accent text-sm font-semibold tracking-wider uppercase">Favorit Pelanggan</span>
                        <h2 class="section-title mt-2">Bestseller</h2>
                    </div>
                    <a href="{{ route('products.index') }}?bestseller=1" class="group flex items-center text-sm font-semibold text-text-primary hover:text-accent transition-colors duration-200">
                        Lihat Semua
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($bestsellerProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- New Products -->
    @if($newProducts->count() > 0)
        <section class="py-20 bg-surface">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                    <div>
                        <span class="text-accent text-sm font-semibold tracking-wider uppercase">Yang Baru</span>
                        <h2 class="section-title mt-2">Produk Terbaru</h2>
                    </div>
                    <a href="{{ route('products.index') }}?new=1" class="group flex items-center text-sm font-semibold text-text-primary hover:text-accent transition-colors duration-200">
                        Lihat Semua
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($newProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Discount Products -->
    @if($discountProducts->count() > 0)
        <section class="py-20 bg-gradient-to-b from-background to-accent-light/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                    <div>
                        <span class="text-accent text-sm font-semibold tracking-wider uppercase">Harga Spesial</span>
                        <h2 class="section-title mt-2">Diskon Spesial</h2>
                    </div>
                    <a href="{{ route('products.index') }}?discount=1" class="group flex items-center text-sm font-semibold text-text-primary hover:text-accent transition-colors duration-200">
                        Lihat Semua
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($discountProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- About Section -->
    <section id="about" class="py-20 bg-primary relative overflow-hidden">
        <div class="absolute inset-0 opacity-5">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <pattern id="about-grid" width="20" height="20" patternUnits="userSpaceOnUse">
                    <path d="M 20 0 L 0 0 0 20" fill="none" stroke="white" stroke-width="0.3"/>
                </pattern>
                <rect width="100" height="100" fill="url(#about-grid)"/>
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <span class="text-accent text-sm font-semibold tracking-wider uppercase">Tentang Kami</span>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mt-4 mb-8">Artha Store</h2>
                <p class="text-gray-300 text-lg leading-relaxed mb-8">
                    Artha Store adalah toko fashion online yang berdedikasi untuk menyediakan pakaian trendi dan berkualitas dengan harga terjangkau. 
                    Kami percaya bahwa setiap orang berhak tampil stylish tanpa harus mengeluarkan biaya besar.
                    Dengan koleksi yang terus diperbarui, kami memastikan Anda selalu mendapatkan produk terbaru yang sesuai dengan tren terkini.
                </p>
                <div class="flex flex-wrap justify-center gap-8 mt-12">
                    <div class="text-center">
                        <p class="font-serif text-4xl font-bold text-accent">1000+</p>
                        <p class="text-gray-400 text-sm mt-1">Produk</p>
                    </div>
                    <div class="text-center">
                        <p class="font-serif text-4xl font-bold text-accent">5000+</p>
                        <p class="text-gray-400 text-sm mt-1">Pelanggan</p>
                    </div>
                    <div class="text-center">
                        <p class="font-serif text-4xl font-bold text-accent">100%</p>
                        <p class="text-gray-400 text-sm mt-1">Original</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
