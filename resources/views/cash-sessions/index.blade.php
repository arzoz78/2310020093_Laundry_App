@extends('layouts.app')

@section('title', 'Sesi Kas')

@section('content')
    <div class="space-y-4">
        <h1 class="text-2xl font-bold text-gray-800">Sesi Kas</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Buka Kas --}}
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold mb-2">Buka Kas Baru</h2>
            <form method="POST" action="{{ route('cash-sessions.open') }}" class="flex gap-2 items-end">
                @csrf
                <div>
                    <label class="block text-xs text-gray-500">Kas Awal (Rp)</label>
                    <input type="number" name="kas_awal" min="0" step="1"
                           class="rounded border-gray-300 text-sm w-40" required>
                </div>
                <button class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700 text-sm">Buka Kas</button>
            </form>
        </div>

        {{-- Daftar sesi kas --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Kasir</th>
                        <th class="px-4 py-2 text-left">Buka</th>
                        <th class="px-4 py-2 text-left">Tutup</th>
                        <th class="px-4 py-2 text-left">Kas Awal</th>
                        <th class="px-4 py-2 text-left">Kas Sistem</th>
                        <th class="px-4 py-2 text-left">Kas Fisik</th>
                        <th class="px-4 py-2 text-left">Selisih</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sessions as $session)
                        <tr>
                            <td class="px-4 py-2">{{ $session->kasir->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $session->buka->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2">{{ $session->tutup ? $session->tutup->format('d/m/Y H:i') : '-' }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($session->kas_awal, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($session->kas_sistem, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">{{ $session->kas_fisik !== null ? 'Rp ' . number_format($session->kas_fisik, 0, ',', '.') : '-' }}</td>
                            <td class="px-4 py-2">{{ $session->status === 'closed' ? 'Rp ' . number_format($session->selisih, 0, ',', '.') : '-' }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs rounded {{ $session->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $session->status === 'open' ? 'Buka' : 'Tutup' }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                @if($session->status === 'open')
                                    <form method="POST" action="{{ route('cash-sessions.close', $session) }}" class="flex gap-1">
                                        @csrf
                                        <input type="number" name="kas_fisik" min="0" step="1"
                                               placeholder="Kas fisik"
                                               class="rounded border-gray-300 text-xs w-28" required>
                                        <button class="px-2 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                            Tutup Kas
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-500">Belum ada sesi kas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $sessions->links() }}
    </div>
@endsection
