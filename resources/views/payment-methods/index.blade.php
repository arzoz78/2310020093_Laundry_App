@extends('layouts.app')

@section('title', 'Metode Bayar')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Metode Bayar</h1>
            <a href="{{ route('payment-methods.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                + Tambah Metode Bayar
            </a>
        </div>

        {{-- Form pencarian: bisa by kode atau nama --}}
        <form method="GET" action="{{ route('payment-methods.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari kode atau nama metode bayar..."
                   class="border-gray-300 rounded-md shadow-sm text-sm w-72">
            <button type="submit"
                    class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded text-sm">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('payment-methods.index') }}"
                   class="text-gray-500 px-3 py-2 text-sm hover:underline">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-left">
                    <tr>
                        <th class="px-4 py-2">Kode</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Tipe</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentMethods as $paymentMethod)
                        <tr class="border-t">
                            <td class="px-4 py-2 font-medium">{{ $paymentMethod->code }}</td>
                            <td class="px-4 py-2">{{ $paymentMethod->name }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $paymentMethod->type === 'qris' ? 'bg-blue-100 text-blue-700' : ($paymentMethod->type === 'ewallet' ? 'bg-purple-100 text-purple-700' : ($paymentMethod->type === 'transfer' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-700')) }}">
                                    {{ $paymentMethod->type }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                @if($paymentMethod->is_active)
                                    <span class="text-green-600 text-xs">Aktif</span>
                                @else
                                    <span class="text-red-600 text-xs">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('payment-methods.edit', $paymentMethod) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('payment-methods.destroy', $paymentMethod) }}" class="inline"
                                      onsubmit="return confirm('Hapus metode bayar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                                Tidak ada metode bayar ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $paymentMethods->links() }}
    </div>
@endsection
