@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="space-y-4">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Pembayaran</h1>

        <form method="GET" action="{{ route('payments.index') }}" class="flex gap-2 items-end">
            <div>
                <label class="block text-xs text-gray-500">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="rounded border-gray-300 text-sm">
            </div>
            <button class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Filter</button>
        </form>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Pembayaran</th>
                        <th class="px-4 py-2 text-left">Order</th>
                        <th class="px-4 py-2 text-left">Pelanggan</th>
                        <th class="px-4 py-2 text-left">Nominal</th>
                        <th class="px-4 py-2 text-left">Metode</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $payment)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $payment->payment_number }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('orders.show', $payment->order) }}" class="text-blue-600 hover:underline">
                                    {{ $payment->order->order_number }}
                                </a>
                            </td>
                            <td class="px-4 py-2">{{ $payment->order->customer->name ?? '-' }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">{{ $payment->method->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $payments->links() }}
    </div>
@endsection
