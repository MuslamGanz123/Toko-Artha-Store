@extends('layouts.app')

@section('title', 'Produk - Artha Store')
@section('description', 'Jelajahi koleksi produk fashion terbaik di Artha Store')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-72 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-border p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-serif font-bold text-text-primary">Filter</h3>
                        @if(request()->hasAny(['search', 'category', 'sort']))
                            <a href="{{ route('products.index') }}" class="text-xs text-accent hover:text-accent-dark font-medium">Reset</a>
                        @endif
                    </div>

                    <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-text-primary mb-2">Cari</label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    name="search" 
                                    id="search" 
                                    value="{{ request('search') }}" 
                                    placeholder="Cari produk..." 
                                    class="input-field pl-10"
                                >
                                <svg class="w-4 h-4 text-text-secondary absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-text-primary mb-2">Kategori</label>
                            <select name="category" id="category" class="input-field cursor-pointer">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sort -->
                        <div>
                            <label for="sort" class="block text-sm font-medium text-text-primary mb-2">Urutkan</label>
                            <select name="sort" id="sort" class="input-field cursor-pointer">
                                <option value="">Terbaru</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full btn-primary">
                            Terapkan Filter
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="flex-1">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h1 class="section-title">
                            @if(request('featured'))
                                Produk Unggulan
                            @elseif(request('bestseller'))
                                Bestseller
                            @elseif(request('new'))
                                Produk Baru
                            @elseif(request('discount'))
                                Diskon Spesial
                            @else
                                Semua Produk
                            @endif
                        </h1>
                        <p class="text-text-secondary mt-2">{{ $products->total() }} produk ditemukan</p>
                    </div>
                </div>

                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                        @foreach($products as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-20">
                        <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-text-secondary text-lg mb-4">Tidak ada produk ditemukan.</p>
                        @if(request()->hasAny(['search', 'category', 'sort']))
                            <a href="{{ route('products.index') }}" class="btn-outline">Lihat semua produk</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
