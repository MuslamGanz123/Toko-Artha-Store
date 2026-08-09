@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Baru')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-border overflow-hidden">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-serif font-bold text-text-primary">Tambah Kategori Baru</h3>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-text-primary mb-2">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="input-field" required>
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-text-primary mb-2">Slug</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="input-field" required>
                    @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-text-primary mb-2">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="input-field resize-none">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-text-primary mb-2">Gambar Kategori</label>
                    <input type="file" name="image" id="image" accept="image/*" class="input-field file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent-light file:text-accent-dark hover:file:bg-accent/20">
                    @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-text-primary mb-2">Status</label>
                    <select name="status" id="status" class="input-field" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
