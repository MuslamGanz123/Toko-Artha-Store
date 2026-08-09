@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan Toko')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-border overflow-hidden">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-serif font-bold text-text-primary">Pengaturan Toko</h3>
            </div>
            <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6 md:p-8 space-y-6">
                @csrf
                <div>
                    <label for="store_name" class="block text-sm font-medium text-text-primary mb-2">Nama Toko</label>
                    <input type="text" name="store_name" id="store_name" value="{{ old('store_name', $settings['store_name']) }}" class="input-field" required>
                    @error('store_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="store_description" class="block text-sm font-medium text-text-primary mb-2">Deskripsi Toko</label>
                    <textarea name="store_description" id="store_description" rows="3" class="input-field resize-none">{{ old('store_description', $settings['store_description']) }}</textarea>
                    @error('store_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="store_email" class="block text-sm font-medium text-text-primary mb-2">Email</label>
                        <input type="email" name="store_email" id="store_email" value="{{ old('store_email', $settings['store_email']) }}" class="input-field" required>
                        @error('store_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="store_phone" class="block text-sm font-medium text-text-primary mb-2">Telepon</label>
                        <input type="text" name="store_phone" id="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}" class="input-field">
                        @error('store_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="whatsapp_number" class="block text-sm font-medium text-text-primary mb-2">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" class="input-field" required>
                        @error('whatsapp_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="currency" class="block text-sm font-medium text-text-primary mb-2">Mata Uang</label>
                        <input type="text" name="currency" id="currency" value="{{ old('currency', $settings['currency']) }}" class="input-field" required>
                        @error('currency')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="store_address" class="block text-sm font-medium text-text-primary mb-2">Alamat</label>
                    <textarea name="store_address" id="store_address" rows="3" class="input-field resize-none">{{ old('store_address', $settings['store_address']) }}</textarea>
                    @error('store_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end pt-4">
                    <button type="submit" class="btn-primary">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
