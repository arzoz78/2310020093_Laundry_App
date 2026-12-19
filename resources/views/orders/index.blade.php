@extends('layouts.app')

@section('title', 'Daftar Order')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Order</h1>
            <a href="{{ route('orders.create') }}"
               class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">
                + Order Baru
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('orders.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari no. nota, nama, atau no HP..."
                   class="flex-1 rounded border-gray-300 shadow-sm">
            <button class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cari</button>
        </form>

        {{-- Tabel order --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Nota</th>
                        <th class="px-4 py-2 text-left">Pelanggan</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Total</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Bayar</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $order->order_number }}</td>
                            <td class="px-4 py-2">{{ $order->customer->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $order->received_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs rounded bg-slate-100">{{ $order->status }}</span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs rounded {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('orders.show', $order) }}" class="text-slate-700 hover:underline">Detail</a>
                                <a href="{{ route('orders.print', $order) }}" target="_blank" class="text-slate-700 hover:underline">Nota</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                Belum ada order.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
@endsection
