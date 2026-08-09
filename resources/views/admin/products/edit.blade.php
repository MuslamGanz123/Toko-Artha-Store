@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl border border-border overflow-hidden">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-serif font-bold text-text-primary">Edit Produk</h3>
            </div>
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-text-primary mb-2">Nama Produk</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="input-field" required>
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slug" class="block text-sm font-medium text-text-primary mb-2">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" class="input-field" required>
                        @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sku" class="block text-sm font-medium text-text-primary mb-2">SKU</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" class="input-field" required>
                        @error('sku')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-text-primary mb-2">Kategori</label>
                        <select name="category_id" id="category_id" class="input-field" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-medium text-text-primary mb-2">Harga</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" class="input-field" required>
                        @error('price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="discount_price" class="block text-sm font-medium text-text-primary mb-2">Harga Diskon</label>
                        <input type="number" name="discount_price" id="discount_price" value="{{ old('discount_price', $product->discount_price) }}" step="0.01" class="input-field">
                        @error('discount_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="stock" class="block text-sm font-medium text-text-primary mb-2">Stok</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" class="input-field" required>
                        @error('stock')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="material" class="block text-sm font-medium text-text-primary mb-2">Material</label>
                        <input type="text" name="material" id="material" value="{{ old('material', $product->material) }}" class="input-field">
                        @error('material')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-text-primary mb-2">Status</label>
                        <select name="status" id="status" class="input-field" required>
                            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="out_of_stock" {{ old('status', $product->status) == 'out_of_stock' ? 'selected' : '' }}>Stok Habis</option>
                        </select>
                        @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-text-primary mb-2">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="input-field resize-none">{{ old('description', $product->description) }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="size_guide" class="block text-sm font-medium text-text-primary mb-2">Panduan Ukuran</label>
                    <textarea name="size_guide" id="size_guide" rows="3" class="input-field resize-none">{{ old('size_guide', $product->size_guide) }}</textarea>
                    @error('size_guide')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="shipping_info" class="block text-sm font-medium text-text-primary mb-2">Informasi Pengiriman</label>
                    <textarea name="shipping_info" id="shipping_info" rows="3" class="input-field resize-none">{{ old('shipping_info', $product->shipping_info) }}</textarea>
                    @error('shipping_info')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-wrap gap-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-border text-accent shadow-sm focus:border-accent focus:ring-accent">
                        <span class="ml-2 text-sm text-text-primary">Featured</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }} class="rounded border-border text-accent shadow-sm focus:border-accent focus:ring-accent">
                        <span class="ml-2 text-sm text-text-primary">Bestseller</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_new" value="1" {{ old('is_new', $product->is_new) ? 'checked' : '' }} class="rounded border-border text-accent shadow-sm focus:border-accent focus:ring-accent">
                        <span class="ml-2 text-sm text-text-primary">New</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_discount" value="1" {{ old('is_discount', $product->is_discount) ? 'checked' : '' }} class="rounded border-border text-accent shadow-sm focus:border-accent focus:ring-accent">
                        <span class="ml-2 text-sm text-text-primary">Diskon</span>
                    </label>
                </div>
                <div>
                    <label for="images" class="block text-sm font-medium text-text-primary mb-2">Gambar Produk</label>
                    <input type="file" name="images[]" id="images" multiple accept="image/*" class="input-field file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent-light file:text-accent-dark hover:file:bg-accent/20">
                    @error('images.*')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    @if($product->images->count() > 0)
                        <div class="mt-4 flex flex-wrap gap-3">
                            @foreach($product->images as $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="h-16 w-16 object-cover rounded-lg border border-border" alt="">
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.products.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
