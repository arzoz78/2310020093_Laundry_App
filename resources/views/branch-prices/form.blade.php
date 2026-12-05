@extends('layouts.app')

@section('title', $price->exists ? 'Edit Harga Cabang' : 'Tambah Harga Cabang')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            {{ $price->exists ? 'Edit Harga Cabang' : 'Tambah Harga Cabang' }}
        </h1>

        <form method="POST"
              action="{{ $price->exists ? route('branch-prices.update', $price) : route('branch-prices.store') }}"
              class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            @if($price->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700">Cabang</label>
                <select name="branch_id" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">-- Pilih Cabang --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" @selected(old('branch_id', $price->branch_id) == $branch->id)>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
                @error('branch_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Layanan</label>
                <select name="service_id" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id', $price->service_id) == $service->id)>
                            {{ $service->name }} ({{ $service->code }}) — pusat: Rp {{ number_format($service->base_price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('service_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Harga Cabang (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $price->price) }}" required min="0"
                       class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('price')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Berlaku Dari</label>
                    <input type="date" name="effective_from" value="{{ old('effective_from', $price->effective_from?->format('Y-m-d')) }}" required
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('effective_from')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Berlaku Sampai (kosong = selamanya)</label>
                    <input type="date" name="effective_until" value="{{ old('effective_until', $price->effective_until?->format('Y-m-d')) }}"
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('effective_until')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Simpan
                </button>
                <a href="{{ route('branch-prices.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
