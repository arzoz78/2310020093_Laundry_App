@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Owner (Semua Cabang)</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Total Omzet Hari Ini</div>
                <div class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Order Belum Lunas</div>
                <div class="text-3xl font-bold text-yellow-600">{{ $belumLunas }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Jumlah Cabang</div>
                <div class="text-3xl font-bold text-gray-800">{{ $omzetPerCabang->count() }}</div>
            </div>
        </div>

        {{-- Perbandingan omzet per cabang --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <div class="px-4 py-2 font-semibold border-b">Perbandingan Omzet per Cabang (Hari Ini)</div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Cabang</th>
                        <th class="px-4 py-2 text-right">Omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($omzetPerCabang as $row)
                        <tr>
                            <td class="px-4 py-2">{{ $row->name }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-4 text-center text-gray-400">Belum ada omzet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('reports.index') }}" class="inline-block px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700 text-sm">
            📊 Lihat Laporan Lengkap
        </a>
    </div>
@endsection
