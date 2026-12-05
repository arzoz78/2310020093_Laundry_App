@extends('layouts.app')

@section('title', 'Harga Cabang')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Harga Cabang</h1>
            <a href="{{ route('branch-prices.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                + Tambah Harga Cabang
            </a>
        </div>

        <p class="text-sm text-gray-500">
            Atur harga khusus per cabang. Jika sebuah layanan tidak punya harga khusus di cabang tertentu,
            maka harga pusat (base price) yang dipakai.
        </p>

        <form method="GET" action="{{ route('branch-prices.index') }}" class="flex gap-2">
            <select name="branch_id" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Semua Cabang</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded text-sm">
                Filter
            </button>
            @if(request('branch_id'))
                <a href="{{ route('branch-prices.index') }}" class="text-gray-500 px-3 py-2 text-sm hover:underline">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-left">
                    <tr>
                        <th class="px-4 py-2">Cabang</th>
                        <th class="px-4 py-2">Layanan</th>
                        <th class="px-4 py-2">Harga Pusat</th>
                        <th class="px-4 py-2">Harga Cabang</th>
                        <th class="px-4 py-2">Berlaku Dari</th>
                        <th class="px-4 py-2">Berlaku Sampai</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prices as $price)
                        <tr class="border-t">
                            <td class="px-4 py-2 font-medium">{{ $price->branch->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $price->service->name ?? '-' }}</td>
                            <td class="px-4 py-2 text-gray-500">
                                Rp {{ number_format($price->service->base_price ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-2 font-semibold text-green-700">
                                Rp {{ number_format($price->price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-2">{{ $price->effective_from->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">{{ $price->effective_until ? $price->effective_until->format('d/m/Y') : 'Selamanya' }}</td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('branch-prices.edit', $price) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('branch-prices.destroy', $price) }}" class="inline"
                                      onsubmit="return confirm('Hapus harga cabang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-400">
                                Belum ada harga khusus cabang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $prices->links() }}
    </div>
@endsection
