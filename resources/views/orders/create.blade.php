@extends('layouts.app')

@section('title', 'Order Baru')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Order Baru</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
            @csrf

            {{-- Pelanggan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Pelanggan</label>
                <select name="customer_id" required class="mt-1 w-full rounded border-gray-300 shadow-sm">
                    <option value="">— Pilih Pelanggan —</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Item layanan --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium text-gray-700">Item Layanan</label>
                    <button type="button" onclick="addItem()"
                            class="px-3 py-1 bg-slate-200 rounded hover:bg-slate-300 text-sm">
                        + Tambah Item
                    </button>
                </div>

                <div id="items" class="space-y-3">
                    {{-- Baris item akan ditambah via JS --}}
                </div>
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Catatan (opsional)</label>
                <textarea name="notes" rows="2" class="mt-1 w-full rounded border-gray-300 shadow-sm">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">
                    Simpan Order
                </button>
                <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                    Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Data layanan untuk JS --}}
    <script>
        const services = @json($services->map(fn($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'unit' => $s->unit,
            'price' => $s->current_price,
        ]));

        function addItem() {
            const container = document.getElementById('items');
            const index = container.children.length;

            const div = document.createElement('div');
            div.className = 'grid grid-cols-12 gap-2 items-start bg-gray-50 p-3 rounded';
            div.innerHTML = `
                <div class="col-span-5">
                    <select name="items[${index}][service_id]" required onchange="updatePrice(this, ${index})"
                            class="w-full rounded border-gray-300 shadow-sm text-sm">
                        <option value="">— Layanan —</option>
                        ${services.map(s => `<option value="${s.id}" data-price="${s.price}" data-unit="${s.unit}">${s.name} (Rp ${s.price.toLocaleString('id-ID')}/${s.unit})</option>`).join('')}
                    </select>
                </div>
                <div class="col-span-2">
                    <input type="number" step="0.01" name="items[${index}][quantity]" required
                           placeholder="Qty" oninput="calcSubtotal(${index})"
                           class="w-full rounded border-gray-300 shadow-sm text-sm">
                </div>
                <div class="col-span-2">
                    <input type="text" id="price-${index}" readonly placeholder="Harga"
                           class="w-full rounded border-gray-200 bg-gray-100 text-sm text-gray-600">
                </div>
                <div class="col-span-2">
                    <input type="text" id="subtotal-${index}" readonly placeholder="Subtotal"
                           class="w-full rounded border-gray-200 bg-gray-100 text-sm text-gray-600">
                </div>
                <div class="col-span-1">
                    <button type="button" onclick="this.parentElement.parentElement.remove()"
                            class="w-full px-2 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 text-sm">
                        ✕
                    </button>
                </div>
                <input type="hidden" name="items[${index}][item_notes]" value="">
            `;
            container.appendChild(div);
        }

        function updatePrice(select, index) {
            const opt = select.options[select.selectedIndex];
            const price = parseFloat(opt.dataset.price || 0);
            const qty = select.closest('.grid').querySelector(`input[name="items[${index}][quantity]"]`).value || 0;
            document.getElementById(`price-${index}`).value = 'Rp ' + price.toLocaleString('id-ID');
            document.getElementById(`subtotal-${index}`).value = 'Rp ' + (price * qty).toLocaleString('id-ID');
        }

        function calcSubtotal(index) {
            const select = document.querySelector(`select[name="items[${index}][service_id]"]`);
            const opt = select.options[select.selectedIndex];
            const price = parseFloat(opt.dataset.price || 0);
            const qty = select.closest('.grid').querySelector(`input[name="items[${index}][quantity]"]`).value || 0;
            document.getElementById(`subtotal-${index}`).value = 'Rp ' + (price * qty).toLocaleString('id-ID');
        }
    </script>
@endsection
