<?php

namespace App\Services;

use App\Models\BranchServicePrice;
use App\Models\Service;

class PricingService
{
    /**
     * Ambil harga layanan untuk sebuah cabang.
     * Prioritas: harga cabang yang sedang berlaku > base_price (harga pusat).
     *
     * @return int Harga dalam rupiah (bulat)
     */
    public function priceFor(int $branchId, int $serviceId): int
    {
        $service = Service::find($serviceId);

        if (!$service) {
            return 0;
        }

        // Cari harga cabang yang sedang berlaku hari ini
        $branchPrice = BranchServicePrice::where('branch_id', $branchId)
            ->where('service_id', $serviceId)
            ->whereDate('effective_from', '<=', now())
            ->where(function ($q) {
                $q->whereNull('effective_until')
                  ->orWhereDate('effective_until', '>=', now());
            })
            ->orderByDesc('effective_from')
            ->first();

        // Jika ada harga cabang yang berlaku, pakai itu; jika tidak, pakai base_price
        return (int) ($branchPrice?->price ?? $service->base_price);
    }

    /**
     * Apakah layanan tersedia (aktif) di sebuah cabang.
     */
    public function isAvailableAt(int $branchId, int $serviceId): bool
    {
        $service = Service::find($serviceId);

        return $service && $service->is_active;
    }
}
