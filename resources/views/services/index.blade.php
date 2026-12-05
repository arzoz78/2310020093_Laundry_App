@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Layanan</h1>
            <a href="{{ route('services.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                + Tambah Layanan
            </a>
        </div>

        <form method="GET" action="{{ route('services.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari kode atau nama layanan..."
                   class="border-gray-300 rounded-md shadow-sm text-sm w-72">
            <button type="submit"
                    class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded text-sm">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('services.index') }}" class="text-gray-500 px-3 py-2 text-sm hover:underline">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-left">
                    <tr>
                        <th class="px-4 py-2">Kode</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Kategori</th>
                        <th class="px-4 py-2">Unit</th>
                        <th class="px-4 py-2">Harga Pusat</th>
                        <th class="px-4 py-2">Min. Qty</th>
                        <th class="px-4 py-2">Estimasi</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr class="border-t">
                            <td class="px-4 py-2 font-mono text-xs">{{ $service->code }}</td>
                            <td class="px-4 py-2 font-medium">{{ $service->name }}</td>
                            <td class="px-4 py-2 text-gray-500">{{ $service->category->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $service->unit }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($service->base_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">{{ $service->minimum_quantity }} {{ $service->unit }}</td>
                            <td class="px-4 py-2">{{ $service->estimated_hours ? $service->estimated_hours . ' jam' : '-' }}</td>
                            <td class="px-4 py-2">
                                @if($service->is_active)
                                    <span class="text-green-600 text-xs">Aktif</span>
                                @else
                                    <span class="text-red-600 text-xs">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('services.edit', $service) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('services.destroy', $service) }}" class="inline"
                                      onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-gray-400">
                                Tidak ada layanan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $services->links() }}
    </div>
@endsection
