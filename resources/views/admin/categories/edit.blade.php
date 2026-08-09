@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-border overflow-hidden">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-serif font-bold text-text-primary">Edit Kategori</h3>
            </div>
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
                @csrf @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-medium text-text-primary mb-2">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="input-field" required>
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-text-primary mb-2">Slug</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" class="input-field" required>
                    @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-text-primary mb-2">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="input-field resize-none">{{ old('description', $category->description) }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-text-primary mb-2">Gambar Kategori</label>
                    <input type="file" name="image" id="image" accept="image/*" class="input-field file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent-light file:text-accent-dark hover:file:bg-accent/20">
                    @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    @if($category->image)
                        <div class="mt-4">
                            <img src="{{ asset('storage/' . $category->image) }}" class="h-32 w-32 object-cover rounded-lg border border-border" alt="{{ $category->name }}">
                        </div>
                    @endif
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-text-primary mb-2">Status</label>
                    <select name="status" id="status" class="input-field" required>
                        <option value="active" {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
