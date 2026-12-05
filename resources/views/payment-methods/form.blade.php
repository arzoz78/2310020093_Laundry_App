@extends('layouts.app')

@section('title', $paymentMethod->exists ? 'Edit Metode Bayar' : 'Tambah Metode Bayar')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            {{ $paymentMethod->exists ? 'Edit Metode Bayar' : 'Tambah Metode Bayar' }}
        </h1>
        <form method="POST"
              action="{{ $paymentMethod->exists ? route('payment-methods.update', $paymentMethod) : route('payment-methods.store') }}"
              class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            @if($paymentMethod->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700">Kode</label>
                <input type="text" name="code" value="{{ old('code', $paymentMethod->code) }}" required
                       placeholder="Contoh: CASH, QRIS, TF"
                       class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('code')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" required
                       class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe</label>
                <select name="type" class="mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @foreach(['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer Bank', 'ewallet' => 'E-Wallet'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $paymentMethod->type ?: 'cash') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       @checked(old('is_active', $paymentMethod->is_active ?? true)) class="rounded">
                <label for="is_active" class="text-sm text-gray-700">Aktif</label>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    Simpan
                </button>
                <a href="{{ route('payment-methods.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
