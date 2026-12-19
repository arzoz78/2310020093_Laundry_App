@extends('layouts.app')

@section('title', 'Komplain Baru')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Komplain Baru</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded mb-4">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <div class="mb-4 text-sm text-gray-600">
                Order: <span class="font-mono font-semibold">{{ $order->order_number }}</span>
            </div>

            <form method="POST" action="{{ route('complaints.store', $order) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Deskripsi Komplain</label>
                    <textarea name="description" rows="4" class="w-full rounded border-gray-300 shadow-sm text-sm" required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">ID Item (opsional)</label>
                    <input type="number" name="item_id" class="w-full rounded border-gray-300 shadow-sm text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Foto (opsional)</label>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="w-full text-sm">
                    <div class="text-xs text-gray-400 mt-1">Format: JPG/PNG, maksimal 2MB. Disimpan di private storage.</div>
                </div>

                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Simpan Komplain</button>
                    <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 text-sm">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
