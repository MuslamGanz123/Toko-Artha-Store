@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_title', 'Laporan Penjualan')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-border p-6">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap gap-3 items-end">
                <div>
                    <label for="period" class="block text-sm font-medium text-text-primary mb-2">Periode</label>
                    <select name="period" id="period" onchange="this.form.submit()" class="input-field">
                        <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="7days" {{ $period == '7days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="30days" {{ $period == '30days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                        <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Tampilkan</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-border p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-green-50 text-green-600 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-text-secondary">Total Penjualan</p>
                        <p class="text-2xl font-bold text-text-primary">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-border p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-text-secondary">Total Pesanan</p>
                        <p class="text-2xl font-bold text-text-primary">{{ $totalOrders }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border p-6">
            <h3 class="text-lg font-serif font-bold text-text-primary mb-6">Penjualan Harian</h3>
            @if($dailySales->count() > 0)
                <div class="space-y-3">
                    @foreach($dailySales as $sale)
                        <div class="flex items-center justify-between py-3 border-b border-border last:border-b-0">
                            <span class="text-sm text-text-secondary">{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</span>
                            <span class="text-sm font-semibold text-text-primary">Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-text-secondary text-center py-8">Tidak ada data penjualan untuk periode ini.</p>
            @endif
        </div>
    </div>
@endsection
