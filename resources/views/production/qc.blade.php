@extends('layouts.app')

@section('title', 'QC & Penyerahan')

@section('content')
    <div class="space-y-4">
        <h1 class="text-2xl font-bold text-gray-800">QC & Penyerahan</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <p class="text-sm text-gray-600">
            Order yang <strong>semua item-nya sudah "Siap Diambil"</strong> tampil di sini untuk diserahkan ke pelanggan.
        </p>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Nota</th>
                        <th class="px-4 py-2 text-left">Pelanggan</th>
                        <th class="px-4 py-2 text-left">Item</th>
                        <th class="px-4 py-2 text-left">Total</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $order->order_number }}</td>
                            <td class="px-4 py-2">{{ $order->customer->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $order->items->count() }} item (semua siap)</td>
                            <td class="px-4 py-2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('production.complete', $order) }}"
                                      onsubmit="return confirm('Serahkan order {{ $order->order_number }} ke pelanggan?')">
                                    @csrf
                                    <button class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700">
                                        Serahkan (Selesai)
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                Belum ada order yang siap diserahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
@endsection
