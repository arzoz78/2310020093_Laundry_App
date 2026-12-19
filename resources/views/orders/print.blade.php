<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            width: 58mm;
            padding: 2mm;
            color: #000;
        }

        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 2mm 0; }

        .row { display: flex; justify-content: space-between; }
        .row .label { flex: 1; }
        .row .value { text-align: right; }

        .item { margin-bottom: 1mm; }
        .item-name { font-weight: bold; }
        .item-detail { display: flex; justify-content: space-between; padding-left: 2mm; }

        .total { font-size: 13px; font-weight: bold; }

        @media print {
            body { width: 58mm; }
            @page { size: 58mm auto; margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    {{-- Kop nota --}}
    <div class="center">
        <div class="bold" style="font-size: 13px;">LAUNDRY APP</div>
        <div>{{ $order->branch->name }}</div>
        <div>{{ $order->branch->address ?? '-' }}</div>
    </div>

    <div class="divider"></div>

    {{-- Info order --}}
    <div class="row"><span class="label">No. Nota</span><span class="value">{{ $order->order_number }}</span></div>
    <div class="row"><span class="label">Tanggal</span><span class="value">{{ $order->received_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span class="label">Pelanggan</span><span class="value">{{ $order->customer->name ?? '-' }}</span></div>
    <div class="row"><span class="label">No. HP</span><span class="value">{{ $order->customer->phone ?? '-' }}</span></div>
    <div class="row"><span class="label">Kasir</span><span class="value">{{ $order->creator->name ?? '-' }}</span></div>

    <div class="divider"></div>

    {{-- Item --}}
    @foreach($order->items as $item)
        <div class="item">
            <div class="item-name">{{ $item->service_name_snapshot }}</div>
            <div class="item-detail">
                <span>{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit_snapshot }}</span>
                <span>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
            </div>
            <div class="item-detail">
                <span></span>
                <span>= Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="divider"></div>

    {{-- Total --}}
    <div class="row total"><span class="label">TOTAL</span><span class="value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span></div>

    <div class="divider"></div>

    {{-- Estimasi --}}
    <div class="row"><span class="label">Estimasi Selesai</span><span class="value">{{ $order->estimated_completion_at?->format('d/m/Y') ?? '-' }}</span></div>

    <div class="divider"></div>

    {{-- Footer --}}
    <div class="center">
        <div>Terima kasih sudah mempercayakan</div>
        <div>laundry Anda kepada kami</div>
        <div style="margin-top: 2mm;">*** Simpan nota ini ***</div>
    </div>

</body>
</html>
