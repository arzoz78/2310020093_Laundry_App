@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Laporan</h1>
            <a href="{{ route('reports.export', request()->query()) }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                📥 Ekspor CSV
            </a>
        </div>

        {{-- Filter tanggal --}}
        <form method="GET" action="{{ route('reports.index') }}" class="flex gap-2 items-end bg-white p-4 rounded-lg shadow">
            <div>
                <label class="block text-xs text-gray-500">Periode</label>
                <select name="period" class="rounded border-gray-300 text-sm">
                    <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500">Mulai</label>
                <input type="date" name="start" value="{{ $start }}" class="rounded border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-500">Sampai</label>
                <input type="date" name="end" value="{{ $end }}" class="rounded border-gray-300 text-sm">
            </div>
            <button class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700 text-sm">Filter</button>
        </form>

        {{-- Penjualan per cabang --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <div class="px-4 py-2 font-semibold border-b">Penjualan per Cabang</div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Cabang</th>
                        <th class="px-4 py-2 text-right">Total</th>
                        <th class="px-4 py-2 text-right">Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sales as $row)
                        <tr>
                            <td class="px-4 py-2">{{ $row->name }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-right">{{ $row->count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-4 text-center text-gray-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Per layanan --}}
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <div class="px-4 py-2 font-semibold border-b">Penjualan per Layanan</div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Layanan</th>
                            <th class="px-4 py-2 text-right">Qty</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($byService as $row)
                            <tr>
                                <td class="px-4 py-2">{{ $row->service }}</td>
                                <td class="px-4 py-2 text-right">{{ $row->qty }}</td>
                                <td class="px-4 py-2 text-right">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-4 text-center text-gray-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Per metode --}}
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <div class="px-4 py-2 font-semibold border-b">Pembayaran per Metode</div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Metode</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($byMethod as $row)
                            <tr>
                                <td class="px-4 py-2">{{ $row->name }}</td>
                                <td class="px-4 py-2 text-right">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-4 text-center text-gray-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Order belum lunas / piutang --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <div class="px-4 py-2 font-semibold border-b">Order Belum Lunas (Piutang)</div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Nota</th>
                        <th class="px-4 py-2 text-left">Pelanggan</th>
                        <th class="px-4 py-2 text-right">Total</th>
                        <th class="px-4 py-2 text-left">Status Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($unpaid as $order)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $order->order_number }}</td>
                            <td class="px-4 py-2">{{ $order->customer->name ?? '-' }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">{{ $order->payment_status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-gray-400">Semua order sudah lunas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
