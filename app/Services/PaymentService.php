<?php

namespace App\Services;

use App\Models\CashSession;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Bayar order (DP / pelunasan) dengan aman:
     * - lockForUpdate() mencegah sisa tagihan salah hitung
     * - idempotency_key mencegah pembayaran ganda saat retry
     * - status bayar otomatis: unpaid, partial, paid
     */
    public function pay(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            // 1. Cek idempotency key — kalau sudah pernah dipakai, kembalikan yang lama (jangan dobel)
            $existing = Payment::where('idempotency_key', $data['idempotency_key'])->first();
            if ($existing) {
                return $existing;
            }

            // 2. Lock order untuk hitung sisa tagihan (konsisten)
            $order = Order::where('id', $data['order_id'])->lockForUpdate()->firstOrFail();

            // 3. Simpan pembayaran
            $payment = Payment::create([
                'order_id'         => $order->id,
                'branch_id'        => $order->branch_id,
                'payment_method_id'=> $data['payment_method_id'],
                'payment_number'   => $this->generatePaymentNumber($order->branch_id),
                'amount'           => $data['amount'],
                'paid_at'          => $data['paid_at'] ?? now(),
                'reference_number' => $data['reference_number'] ?? null,
                'status'           => 'completed',
                'received_by'      => $data['received_by'] ?? null,
                'idempotency_key'  => $data['idempotency_key'],
            ]);

            // 4. Hitung total sudah dibayar
            $totalPaid = Payment::where('order_id', $order->id)->sum('amount');

            // 5. Perbarui payment_status order
            $newStatus = 'paid';
            if ($totalPaid <= 0) {
                $newStatus = 'unpaid';
            } elseif ($totalPaid < $order->total_amount) {
                $newStatus = 'partial';
            }

            $order->update(['payment_status' => $newStatus]);

            return $payment;
        });
    }

    /**
     * Nomor pembayaran: PAY-{BRANCH}-{YYYYMMDD}-{6 digit}
     */
    private function generatePaymentNumber(int $branchId): string
    {
        $code = \App\Models\Branch::find($branchId)?->code ?? 'GEN';
        $prefix = 'PAY-' . $code . '-' . now()->format('Ymd') . '-';

        $last = Payment::where('payment_number', 'like', $prefix . '%')
            ->orderByDesc('payment_number')
            ->value('payment_number');

        $next = $last ? ((int) substr($last, -6)) + 1 : 1;

        return $prefix . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
