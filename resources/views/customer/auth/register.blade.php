@extends('layouts.app')

@section('title', 'Daftar - Artha Store')
@section('description', 'Buat akun baru di Artha Store')

@section('content')
    <div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
        <!-- Background decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-accent/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-accent/5 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-md w-full relative z-10">
            <div class="bg-white rounded-2xl border border-border shadow-lg shadow-gray-200/50 p-8 md:p-10">
                <div class="text-center mb-10">
                    <a href="{{ route('home') }}" class="inline-block mb-2">
                        <span class="font-serif text-3xl font-bold text-primary">Artha Store</span>
                    </a>
                    <h2 class="text-2xl font-serif font-bold text-text-primary mt-4">Buat Akun</h2>
                    <p class="mt-2 text-sm text-text-secondary">Daftar untuk pengalaman berbelanja yang lebih baik</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-start">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('account.register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-text-primary mb-2">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name') }}" 
                            required
                            autofocus
                            class="input-field"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-text-primary mb-2">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            value="{{ old('email') }}" 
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
                            value="{{ old('phone') }}"
                            class="input-field"
                        >
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-text-primary mb-2">WhatsApp</label>
                        <input 
                            type="text" 
                            name="whatsapp" 
                            id="whatsapp" 
                            value="{{ old('whatsapp') }}"
                            class="input-field"
                        >
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-text-primary mb-2">Alamat</label>
                        <textarea 
                            name="address" 
                            id="address" 
                            rows="3"
                            class="input-field resize-none"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-text-primary mb-2">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required
                            class="input-field"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-text-primary mb-2">Konfirmasi Password</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            id="password_confirmation" 
                            required
                            class="input-field"
                        >
                    </div>

                    <button type="submit" class="w-full btn-primary !py-3">
                        Daftar
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-border text-center">
                    <p class="text-sm text-text-secondary">
                        Sudah punya akun? 
                        <a href="{{ route('account.login') }}" class="text-accent hover:text-accent-dark font-semibold transition-colors duration-200">Masuk</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
