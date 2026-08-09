@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-4 md:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Informasi Pesanan</h3>
            <a href="https://wa.me/{{ $order->customer_whatsapp }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                Hubungi Customer
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">No. Pesanan</p>
                <p class="text-sm font-medium text-gray-900">{{ $order->order_number }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="text-sm font-medium text-gray-900">{{ $order->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Nama Customer</p>
                <p class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">WhatsApp</p>
                <p class="text-sm font-medium text-gray-900">{{ $order->customer_whatsapp }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-sm font-medium text-gray-900">{{ $order->customer_email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Alamat</p>
                <p class="text-sm font-medium text-gray-900">{{ $order->customer_address ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4 md:p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Produk</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Varian</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 md:px-6 py-4 text-sm font-medium text-gray-900">{{ $item->product_name }}</td>
                        <td class="px-4 md:px-6 py-4 text-sm text-gray-500">
                            @if($item->color) Warna: {{ $item->color }}@endif
                            @if($item->size) Ukuran: {{ $item->size }}@endif
                            @if(!$item->color && !$item->size) - @endif
                        </td>
                        <td class="px-4 md:px-6 py-4 text-sm text-gray-500">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="px-4 md:px-6 py-4 text-sm text-gray-500">{{ $item->quantity }}</td>
                        <td class="px-4 md:px-6 py-4 text-sm text-gray-500">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-right">
            <p class="text-sm text-gray-500">Total: <span class="text-lg font-bold text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span></p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4 md:p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h3>
        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2" required>
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="awaiting_payment" {{ $order->status == 'awaiting_payment' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">{{ old('notes', $order->notes) }}</textarea>
            </div>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Update Status
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-4 md:p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Status</h3>
        <div class="flow-root">
            <ul class="-mb-8">
                @foreach($order->statusHistories as $history)
                <li>
                    <div class="relative pb-8">
                        @if(!$loop->last)
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        @endif
                        <div class="relative flex space-x-3">
                            <div>
                                @php
                                    $historyColors = [
                                        'pending' => 'bg-yellow-400',
                                        'confirmed' => 'bg-blue-400',
                                        'awaiting_payment' => 'bg-orange-400',
                                        'processing' => 'bg-orange-400',
                                        'shipped' => 'bg-purple-400',
                                        'completed' => 'bg-green-400',
                                        'cancelled' => 'bg-red-400',
                                    ];
                                @endphp
                                <span class="h-8 w-8 rounded-full {{ $historyColors[$history->status] ?? 'bg-gray-400' }} flex items-center justify-center ring-8 ring-white">
                                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5">
                                <div class="text-sm text-gray-500">
                                    <span class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</span>
                                    @if($history->notes)
                                        - {{ $history->notes }}
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400">{{ $history->created_at->format('d M Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
