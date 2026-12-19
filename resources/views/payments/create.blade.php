@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Pembayaran Order</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded mb-4">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <div class="border-b pb-4">
                <div class="text-sm text-gray-500">Order</div>
                <div class="font-mono font-semibold">{{ $order->order_number }}</div>
                <div class="text-sm text-gray-600">Pelanggan: {{ $order->customer->name ?? '-' }}</div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-gray-500">Total Tagihan</div>
                    <div class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-gray-500">Sudah Dibayar</div>
                    <div class="font-semibold">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-gray-500">Sisa Tagihan</div>
                    <div class="font-semibold text-red-600">Rp {{ number_format($sisa, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-gray-500">Status Bayar</div>
                    <div class="font-semibold">{{ strtoupper($order->payment_status) }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('payments.store', $order) }}" class="space-y-4">
                @csrf
                {{-- Idempotency key unik per form render --}}
                <input type="hidden" name="idempotency_key" value="{{ \Illuminate\Support\Str::uuid() }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                    <input type="number" name="amount" min="1" step="1"
                           value="{{ (int) $sisa }}"
                           class="w-full rounded border-gray-300 shadow-sm text-sm" required>
                    <div class="text-xs text-gray-400 mt-1">Isi sesuai DP atau pelunasan</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Metode Bayar</label>
                    <select name="payment_method_id" class="w-full rounded border-gray-300 shadow-sm text-sm" required>
                        @foreach($methods as $method)
                            <option value="{{ $method->id }}">{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Referensi (opsional)</label>
                    <input type="text" name="reference_number" maxlength="100"
                           class="w-full rounded border-gray-300 shadow-sm text-sm">
                </div>

                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                        Simpan Pembayaran
                    </button>
                    <a href="{{ route('orders.show', $order) }}"
                       class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 text-sm">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
