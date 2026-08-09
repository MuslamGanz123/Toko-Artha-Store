@extends('layouts.app')

@section('title', 'Masuk - Artha Store')
@section('description', 'Masuk ke akun Artha Store Anda')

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
                    <h2 class="text-2xl font-serif font-bold text-text-primary mt-4">Selamat Datang</h2>
                    <p class="mt-2 text-sm text-text-secondary">Masuk ke akun Anda untuk melanjutkan</p>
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

                <form action="{{ route('account.login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-text-primary mb-2">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            value="{{ old('email') }}" 
                            required
                            autofocus
                            class="input-field"
                        >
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

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember" 
                                class="h-4 w-4 text-accent border-border rounded focus:ring-accent"
                            >
                            <label for="remember" class="ml-2 block text-sm text-text-secondary">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="w-full btn-primary !py-3">
                        Masuk
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-border text-center">
                    <p class="text-sm text-text-secondary">
                        Belum punya akun? 
                        <a href="{{ route('account.register') }}" class="text-accent hover:text-accent-dark font-semibold transition-colors duration-200">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
