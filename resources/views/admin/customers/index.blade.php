@extends('layouts.admin')

@section('title', 'Customer')

@section('content')
<div class="mb-6">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="max-w-md">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email customer..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WhatsApp</th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pesanan</th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pembelian</th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($customers as $customer)
                <tr>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $customer->name }}</td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->email }}</td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->phone ?? '-' }}</td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->whatsapp ?? '-' }}</td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $customer->orders_count }}</td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($customer->orders_sum_total ?? 0, 0, ',', '.') }}</td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-indigo-600 hover:text-indigo-900">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 md:px-6 py-4 text-center text-sm text-gray-500">Belum ada customer.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 md:px-6 py-4 border-t border-gray-200">
        {{ $customers->appends(request()->query())->links() }}
    </div>
</div>
@endsection
