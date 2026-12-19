@extends('layouts.app')

@section('title', 'Komplain')

@section('content')
    <div class="space-y-4">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Komplain</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Order</th>
                        <th class="px-4 py-2 text-left">Deskripsi</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Resolusi</th>
                        <th class="px-4 py-2 text-left">Foto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($complaints as $complaint)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $complaint->order->order_number ?? '-' }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Str::limit($complaint->description, 50) }}</td>
                            <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">{{ $complaint->status }}</span></td>
                            <td class="px-4 py-2">{{ $complaint->resolution ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $complaint->photo_path ? 'Ada' : 'Tidak ada' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada komplain.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $complaints->links() }}
    </div>
@endsection
