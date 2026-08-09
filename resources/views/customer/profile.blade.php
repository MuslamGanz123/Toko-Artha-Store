@extends('layouts.app')

@section('title', 'Profil Saya - Artha Store')
@section('description', 'Kelola profil dan pengaturan akun Anda di Artha Store')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-10">
            <h1 class="section-title">Profil Saya</h1>
            <p class="text-text-secondary mt-2">Kelola informasi dan pengaturan akun Anda</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl flex items-start">
                <svg class="w-5 h-5 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-border overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-border">
                <h2 class="text-lg font-serif font-bold text-text-primary">Informasi Profil</h2>
                <p class="text-sm text-text-secondary mt-1">Perbarui informasi profil Anda</p>
            </div>
            <div class="p-6 md:p-8">
                <form action="{{ route('account.profile.update') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-text-primary mb-2">Nama Lengkap</label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                value="{{ old('name', $user->name) }}" 
                                required
                                class="input-field"
                            >
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-text-primary mb-2">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                value="{{ old('email', $user->email) }}" 
                                required
                                class="input-field"
                            >
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-text-primary mb-2">Nomor Telepon</label>
                            <input 
                                type="text" 
                                name="phone" 
                                id="phone" 
                                value="{{ old('phone', $user->phone) }}"
                                class="input-field"
                            >
                        </div>
                        <div>
                            <label for="whatsapp" class="block text-sm font-medium text-text-primary mb-2">WhatsApp</label>
                            <input 
                                type="text" 
                                name="whatsapp" 
                                id="whatsapp" 
                                value="{{ old('whatsapp', $user->whatsapp) }}"
                                class="input-field"
                            >
                        </div>
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-text-primary mb-2">Alamat</label>
                            <textarea 
                                name="address" 
                                id="address" 
                                rows="3"
                                class="input-field resize-none"
                            >{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-border">
                <h2 class="text-lg font-serif font-bold text-text-primary">Ubah Password</h2>
                <p class="text-sm text-text-secondary mt-1">Perbarui password akun Anda</p>
            </div>
            <div class="p-6 md:p-8">
                <form action="{{ route('account.profile.password') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-text-primary mb-2">Password Saat Ini</label>
                            <input 
                                type="password" 
                                name="current_password" 
                                id="current_password" 
                                required
                                class="input-field"
                            >
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-text-primary mb-2">Password Baru</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                required
                                class="input-field"
                            >
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-text-primary mb-2">Konfirmasi Password Baru</label>
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="password_confirmation" 
                                required
                                class="input-field"
                            >
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="btn-primary">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border overflow-hidden">
            <div class="px-6 py-5 border-b border-border">
                <h2 class="text-lg font-serif font-bold text-text-primary">Pesanan Terakhir</h2>
            </div>
            <div class="p-6">
                @if($orders->count() > 0)
                    <div class="space-y-4">
                        @foreach($orders as $order)
                            <div class="flex items-center justify-between py-4 border-b border-border last:border-b-0">
                                <div>
                                    <a href="{{ route('account.orders.show', $order->order_number) }}" class="font-semibold text-text-primary hover:text-accent transition-colors duration-200">
                                        {{ $order->order_number }}
                                    </a>
                                    <p class="text-sm text-text-secondary mt-1">{{ $order->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
                                    @php
                                        $profileStatusColors = [
                                            'pending' => 'bg-yellow-50 text-yellow-700',
                                            'confirmed' => 'bg-blue-50 text-blue-700',
                                            'completed' => 'bg-green-50 text-green-700',
                                            'cancelled' => 'bg-red-50 text-red-700',
                                        ];
                                    @endphp
                                    <span class="inline-block mt-1 px-2.5 py-1 text-xs font-semibold rounded-full {{ $profileStatusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <a href="{{ route('account.orders.show', $order->order_number) }}" class="ml-4 text-text-secondary hover:text-accent transition-colors duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('account.orders') }}" class="block text-center text-accent hover:text-accent-dark font-medium mt-6 transition-colors duration-200">
                        Lihat Semua Pesanan
                    </a>
                @else
                    <div class="text-center py-8">
                        <p class="text-text-secondary mb-4">Belum ada pesanan.</p>
                        <a href="{{ route('products.index') }}" class="btn-primary">
                            Mulai Belanja
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
