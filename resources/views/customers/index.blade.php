@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Pelanggan</h1>
            <a href="{{ route('customers.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                + Tambah Pelanggan
            </a>
        </div>

        {{-- Form pencarian: bisa by nama atau no HP --}}
        <form method="GET" action="{{ route('customers.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari nama atau no HP..."
                   class="border-gray-300 rounded-md shadow-sm text-sm w-72">
            <button type="submit"
                    class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded text-sm">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('customers.index') }}"
                   class="text-gray-500 px-3 py-2 text-sm hover:underline">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-left">
                    <tr>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">No HP</th>
                        <th class="px-4 py-2">Tipe</th>
                        <th class="px-4 py-2">Alamat</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr class="border-t">
                            <td class="px-4 py-2 font-medium">{{ $customer->name }}</td>
                            <td class="px-4 py-2">{{ $customer->phone ?? '-' }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $customer->type === 'member' ? 'bg-green-100 text-green-700' : ($customer->type === 'corporate' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $customer->type }}
                                </span>
                            </td>
                            <td class="px-4 py-2 text-gray-500">{{ $customer->address ?? '-' }}</td>
                            <td class="px-4 py-2">
                                @if($customer->is_active)
                                    <span class="text-green-600 text-xs">Aktif</span>
                                @else
                                    <span class="text-red-600 text-xs">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('customers.edit', $customer) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="inline"
                                      onsubmit="return confirm('Hapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">
                                Tidak ada pelanggan ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $customers->links() }}
    </div>
@endsection
