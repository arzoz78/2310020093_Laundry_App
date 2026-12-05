@extends('layouts.app')

@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            {{ $service->exists ? 'Edit Layanan' : 'Tambah Layanan' }}
        </h1>

        <form method="POST"
              action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}"
              class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            @if($service->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="service_category_id" required
                        class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('service_category_id', $service->service_category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('service_category_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode</label>
                    <input type="text" name="code" value="{{ old('code', $service->code) }}" required
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('code')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Unit</label>
                    <select name="unit" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                        @foreach(['kg', 'pcs', 'm2', 'pasang', 'lembar'] as $unit)
                            <option value="{{ $unit }}" @selected(old('unit', $service->unit) === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>
                    @error('unit')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                       class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga Pusat (Rp)</label>
                    <input type="number" name="base_price" value="{{ old('base_price', $service->base_price) }}" required min="0"
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('base_price')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estimasi (jam)</label>
                    <input type="number" name="estimated_hours" value="{{ old('estimated_hours', $service->estimated_hours) }}" min="1"
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('estimated_hours')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Min. Quantity</label>
                    <input type="number" step="0.01" name="minimum_quantity" value="{{ old('minimum_quantity', $service->minimum_quantity ?? 1) }}" required
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('minimum_quantity')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Quantity Step</label>
                    <input type="number" step="0.01" name="quantity_step" value="{{ old('quantity_step', $service->quantity_step ?? 1) }}" required
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @error('quantity_step')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       @checked(old('is_active', $service->is_active ?? true)) class="rounded">
                <label for="is_active" class="text-sm text-gray-700">Aktif</label>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Simpan
                </button>
                <a href="{{ route('services.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
