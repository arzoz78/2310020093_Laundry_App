<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderNumberGenerator
{
    /**
     * Buat nomor nota urut per cabang per hari.
     * Format: LDR-{KODE_CABANG}-{YYYYMMDD}-{6 digit urut}
     * Contoh: LDR-BJM-20261205-000123
     *
     * Pakai row lock (SELECT ... FOR UPDATE pada order terakhir hari ini)
     * supaya aman untuk concurrent request — BUKAN COUNT(*)+1 yang bisa duplikat.
     */
    public function generate(int $branchId): string
    {
        $branch = Branch::findOrFail($branchId);
        $prefix = sprintf(
            'LDR-%s-%s-',
            strtoupper($branch->code),
            now()->format('Ymd')
        );

        return DB::transaction(function () use ($prefix) {
            // Kunci baris counter di tabel sequence (SELECT ... FOR UPDATE).
            // Ini yang dimaksud modul: "gunakan sequence/row lock, jangan COUNT(*)+1".
            $row = DB::table('order_number_sequences')
                ->where('prefix', $prefix)
                ->lockForUpdate()
                ->first();

            if ($row) {
                $sequence = $row->sequence + 1;
                DB::table('order_number_sequences')
                    ->where('prefix', $prefix)
                    ->update(['sequence' => $sequence]);
            } else {
                $sequence = 1;
                DB::table('order_number_sequences')
                    ->insert(['prefix' => $prefix, 'sequence' => $sequence]);
            }

            return $prefix . str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
        });
    }
}
