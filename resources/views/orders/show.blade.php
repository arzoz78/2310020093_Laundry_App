@extends('layouts.app')

@section('title', 'Detail Order')

@section('content')
    <div class="max-w-3xl space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Detail Order</h1>
            <div class="space-x-2">
                @if($order->payment_status !== 'paid')
                    <a href="{{ route('payments.create', $order) }}"
                       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        💰 Bayar
                    </a>
                @endif
                <a href="{{ route('orders.print', $order) }}" target="_blank"
                   class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">
                    🖨 Cetak Nota
                </a>
                <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                    Kembali
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Info order --}}
        <div class="bg-white rounded-lg shadow p-4 grid grid-cols-2 gap-4 text-sm">
            <div>
                <div class="text-gray-500">No. Nota</div>
                <div class="font-mono font-semibold">{{ $order->order_number }}</div>
            </div>
            <div>
                <div class="text-gray-500">Tanggal Terima</div>
                <div>{{ $order->received_at->format('d/m/Y H:i') }}</div>
            </div>
            <div>
                <div class="text-gray-500">Pelanggan</div>
                <div>{{ $order->customer->name ?? '-' }} ({{ $order->customer->phone ?? '-' }})</div>
            </div>
            <div>
                <div class="text-gray-500">Estimasi Selesai</div>
                <div>{{ $order->estimated_completion_at?->format('d/m/Y H:i') ?? '-' }}</div>
            </div>
            <div>
                <div class="text-gray-500">Status</div>
                <div><span class="px-2 py-1 text-xs rounded bg-slate-100">{{ $order->status }}</span></div>
            </div>
            <div>
                <div class="text-gray-500">Pembayaran</div>
                <div><span class="px-2 py-1 text-xs rounded {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $order->payment_status }}</span></div>
            </div>
        </div>

        {{-- Item --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Layanan</th>
                        <th class="px-4 py-2 text-left">Unit</th>
                        <th class="px-4 py-2 text-right">Qty</th>
                        <th class="px-4 py-2 text-right">Harga</th>
                        <th class="px-4 py-2 text-right">Subtotal</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-2">{{ $item->service_name_snapshot }}</td>
                            <td class="px-4 py-2">{{ $item->unit_snapshot }}</td>
                            <td class="px-4 py-2 text-right">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded bg-slate-100">{{ $item->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 font-semibold">
                        <td colspan="4" class="px-4 py-2 text-right">Total</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($order->notes)
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-gray-500 text-sm mb-1">Catatan</div>
                <div>{{ $order->notes }}</div>
            </div>
        @endif

        {{-- Riwayat pembayaran --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <div class="px-4 py-2 font-semibold text-gray-700 border-b">Riwayat Pembayaran</div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Pembayaran</th>
                        <th class="px-4 py-2 text-right">Nominal</th>
                        <th class="px-4 py-2 text-left">Metode</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($order->payments as $payment)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $payment->payment_number }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">{{ $payment->method->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-gray-400">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
