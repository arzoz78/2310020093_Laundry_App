@extends('layouts.app')

@section('title', 'Antrean Produksi')

@section('content')
    <div class="space-y-4">
        <h1 class="text-2xl font-bold text-gray-800">Antrean Produksi</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter status & tanggal --}}
        <form method="GET" action="{{ route('production.index') }}" class="flex gap-2 items-end">
            <div>
                <label class="block text-xs text-gray-500">Status</label>
                <select name="status" class="rounded border-gray-300 shadow-sm text-sm">
                    <option value="">Semua</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="rounded border-gray-300 shadow-sm text-sm">
            </div>
            <button class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Filter</button>
        </form>

        {{-- Tabel item --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No. Nota</th>
                        <th class="px-4 py-2 text-left">Pelanggan</th>
                        <th class="px-4 py-2 text-left">Layanan</th>
                        <th class="px-4 py-2 text-left">Qty</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $item->order->order_number }}</td>
                            <td class="px-4 py-2">{{ $item->order->customer->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->service_name_snapshot }}</td>
                            <td class="px-4 py-2">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit_snapshot }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs rounded bg-slate-100">
                                    {{ $statuses[$item->status] ?? $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('production.update-status', $item) }}" class="flex gap-1">
                                    @csrf
                                    <select name="status" class="rounded border-gray-300 text-xs">
                                        @foreach($statuses as $key => $label)
                                            <option value="{{ $key }}" {{ $item->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="note" placeholder="Catatan" class="rounded border-gray-300 text-xs w-20">
                                    <button class="px-2 py-1 bg-slate-800 text-white rounded text-xs hover:bg-slate-700">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Tidak ada item dalam antrean.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>
@endsection
