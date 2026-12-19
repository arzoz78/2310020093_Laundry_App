<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;

class ProductionService
{
    /**
     * Status item MVP sesuai modul:
     * received, washing, drying, ironing, finishing, quality_check, ready, problem
     */
    public const ITEM_STATUSES = [
        'received'      => 'Diterima',
        'washing'       => 'Dicuci',
        'drying'        => 'Dijemur/Dikeringkan',
        'ironing'       => 'Disetrika',
        'finishing'     => 'Finishing',
        'quality_check' => 'Quality Control',
        'ready'         => 'Siap Diambil',
        'problem'       => 'Bermasalah',
    ];

    /**
     * Status order ringkasan.
     */
    public const ORDER_STATUSES = [
        'received'  => 'Diterima',
        'process'   => 'Diproses',
        'ready'     => 'Siap Diambil',
        'completed' => 'Selesai/Diserahkan',
        'cancelled' => 'Dibatalkan',
    ];

    /**
     * Ubah status satu item, simpan histori, lalu perbarui ringkasan order.
     * Dipanggil dari action/controller — BUKAN update langsung.
     */
    public function changeItemStatus(OrderItem $item, string $toStatus, ?string $note = null, ?int $changedBy = null): void
    {
        $fromStatus = $item->status;

        $item->update(['status' => $toStatus]);

        $item->statusHistories()->create([
            'from_status' => $fromStatus,
            'to_status'   => $toStatus,
            'note'        => $note,
            'changed_by'  => $changedBy,
            'created_at'  => now(),
        ]);

        $this->syncOrderStatus($item->order);
    }

    /**
     * Ringkasan status order:
     * - jika SEMUA item 'ready'  -> order 'ready'
     * - jika ada item 'problem'  -> order tetap 'process' (perlu penanganan)
     * - selain itu               -> order 'process'
     */
    public function syncOrderStatus(Order $order): void
    {
        $order->load('items');
        $items = $order->items;

        if ($items->isEmpty()) {
            return;
        }

        $allReady = $items->every(fn ($i) => $i->status === 'ready');

        $newStatus = $allReady ? 'ready' : 'process';

        if ($order->status !== 'completed' && $order->status !== $newStatus) {
            $order->update(['status' => $newStatus]);
        }
    }

    /**
     * Serahkan order ke pelanggan -> status 'completed'.
     */
    public function completeOrder(Order $order): void
    {
        $order->update(['status' => 'completed']);
    }
}
