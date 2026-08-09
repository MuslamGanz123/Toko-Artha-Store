@extends('layouts.app')

@section('title', 'Tentang Kami - Artha Store')
@section('description', 'Tentang Artha Store - Toko Fashion Online Terpercaya')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <span class="text-accent text-sm font-semibold tracking-wider uppercase">Tentang Kami</span>
            <h1 class="section-title mt-3">Artha Store</h1>
            <p class="section-subtitle mt-4">Toko fashion online yang menghadirkan koleksi pakaian trendi dan berkualitas dengan harga terjangkau.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="bg-white rounded-2xl border border-border p-8 text-center hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-accent-light rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-serif font-bold text-text-primary mb-3">Kualitas Terbaik</h3>
                <p class="text-text-secondary text-sm leading-relaxed">Kami hanya menjual produk berkualitas tinggi dengan bahan pilihan dan craftsmanship yang attention to detail.</p>
            </div>
            <div class="bg-white rounded-2xl border border-border p-8 text-center hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-accent-light rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-serif font-bold text-text-primary mb-3">Harga Terjangkau</h3>
                <p class="text-text-secondary text-sm leading-relaxed">Harga bersaing tanpa mengorbankan kualitas produk. Nikmah gaya tanpa harus mengeluarkan biaya besar.</p>
            </div>
            <div class="bg-white rounded-2xl border border-border p-8 text-center hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-accent-light rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-6 h-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-serif font-bold text-text-primary mb-3">Pengiriman Cepat</h3>
                <p class="text-text-secondary text-sm leading-relaxed">Pengiriman ke seluruh Indonesia dengan layanan terpercaya dan tracking yang transparan.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border p-8 md:p-10">
            <div class="max-w-3xl mx-auto">
                <h2 class="font-serif text-3xl font-bold text-text-primary mb-6 text-center">Visi & Misi Kami</h2>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-text-primary mb-2">Visi</h3>
                        <p class="text-text-secondary leading-relaxed">Menjadi toko fashion online terpercaya yang memberikan pengalaman berbelanja terbaik untuk pelanggan di seluruh Indonesia.</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-text-primary mb-3">Misi</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-text-secondary">Menyediakan produk fashion berkualitas dengan harga terjangkau</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-text-secondary">Memberikan pelayanan pelanggan yang ramah dan responsif</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-text-secondary">Memastikan pengiriman yang cepat dan aman</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-text-secondary">Terus berinovasi untuk memenuhi kebutuhan fashion pelanggan</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
