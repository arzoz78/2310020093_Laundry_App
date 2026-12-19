@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Cabang</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Order Hari Ini</div>
                <div class="text-3xl font-bold text-gray-800">{{ $ordersToday }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Dalam Proses</div>
                <div class="text-3xl font-bold text-blue-600">{{ $inProcess }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Siap Diambil</div>
                <div class="text-3xl font-bold text-green-600">{{ $ready }}</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <div class="text-xs uppercase text-gray-500">Omzet Hari Ini</div>
                <div class="text-3xl font-bold text-gray-800">Rp {{ number_format($omzetToday, 0, ',', '.') }}</div>
            </div>
        </div>

        <a href="{{ route('reports.index') }}" class="inline-block px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700 text-sm">
            📊 Lihat Laporan Lengkap
        </a>
    </div>
@endsection
