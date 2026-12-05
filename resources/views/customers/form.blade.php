@extends('layouts.app')

@section('title', $customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            {{ $customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}
        </h1>

        <form method="POST"
              action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}"
              class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            @if($customer->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                       class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">No HP</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"
                       class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('phone')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                <textarea name="address" rows="2"
                          class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">{{ old('address', $customer->address) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe</label>
                <select name="type" class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @foreach(['regular', 'member', 'corporate'] as $type)
                        <option value="{{ $type }}" @selected(old('type', $customer->type) === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Catatan</label>
                <textarea name="notes" rows="2"
                          class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">{{ old('notes', $customer->notes) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       @checked(old('is_active', $customer->is_active ?? true)) class="rounded">
                <label for="is_active" class="text-sm text-gray-700">Aktif</label>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Simpan
                </button>
                <a href="{{ route('customers.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
