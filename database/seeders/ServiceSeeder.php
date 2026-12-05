<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori layanan
        $categories = [
            ['name' => 'Kiloan', 'description' => 'Layanan berdasarkan berat (kg)'],
            ['name' => 'Satuan', 'description' => 'Layanan per potong/pieces'],
            ['name' => 'Sepatu', 'description' => 'Layanan cuci sepatu'],
            ['name' => 'Karpet', 'description' => 'Layanan cuci karpet per m²'],
        ];

        foreach ($categories as $cat) {
            ServiceCategory::updateOrCreate(['name' => $cat['name']], $cat);
        }

        $kiloan = ServiceCategory::where('name', 'Kiloan')->first();
        $satuan = ServiceCategory::where('name', 'Satuan')->first();
        $sepatu = ServiceCategory::where('name', 'Sepatu')->first();
        $karpet = ServiceCategory::where('name', 'Karpet')->first();

        // 2. Layanan contoh (harga = base_price / harga pusat)
        $services = [
            [
                'service_category_id' => $kiloan->id,
                'code' => 'CSK',
                'name' => 'Cuci Setrika Kiloan',
                'unit' => 'kg',
                'base_price' => 8000,
                'minimum_quantity' => 1,
                'quantity_step' => 0.5,
                'estimated_hours' => 24,
            ],
            [
                'service_category_id' => $kiloan->id,
                'code' => 'STS',
                'name' => 'Setrika Saja',
                'unit' => 'kg',
                'base_price' => 5000,
                'minimum_quantity' => 1,
                'quantity_step' => 0.5,
                'estimated_hours' => 12,
            ],
            [
                'service_category_id' => $satuan->id,
                'code' => 'KMJ',
                'name' => 'Kemeja',
                'unit' => 'pcs',
                'base_price' => 7000,
                'minimum_quantity' => 1,
                'quantity_step' => 1,
                'estimated_hours' => 24,
            ],
            [
                'service_category_id' => $satuan->id,
                'code' => 'JAS',
                'name' => 'Jas',
                'unit' => 'pcs',
                'base_price' => 25000,
                'minimum_quantity' => 1,
                'quantity_step' => 1,
                'estimated_hours' => 48,
            ],
            [
                'service_category_id' => $sepatu->id,
                'code' => 'DCS',
                'name' => 'Deep Clean Sepatu',
                'unit' => 'pasang',
                'base_price' => 45000,
                'minimum_quantity' => 1,
                'quantity_step' => 1,
                'estimated_hours' => 48,
            ],
            [
                'service_category_id' => $karpet->id,
                'code' => 'CKT',
                'name' => 'Cuci Karpet',
                'unit' => 'm2',
                'base_price' => 12000,
                'minimum_quantity' => 2,
                'quantity_step' => 1,
                'estimated_hours' => 72,
            ],
        ];

        foreach ($services as $svc) {
            Service::updateOrCreate(['code' => $svc['code']], $svc);
        }

        // 3. Harga khusus cabang (branch_service_prices)
        // Contoh: cabang Samarinda (SMD) punya harga berbeda dari harga pusat
        $smd = Branch::where('code', 'SMD')->first();
        $pnk = Branch::where('code', 'PNK')->first();

        // Harga khusus SMD (lebih mahal karena lokasi)
        $smdPrices = [
            'CSK' => 9000,  // pusat 8000
            'STS' => 6000,  // pusat 5000
            'JAS' => 30000, // pusat 25000
        ];

        foreach ($smdPrices as $code => $price) {
            $service = Service::where('code', $code)->first();
            BranchServicePrice::updateOrCreate(
                [
                    'branch_id' => $smd->id,
                    'service_id' => $service->id,
                    'effective_from' => now()->toDateString(),
                ],
                [
                    'price' => $price,
                    'effective_until' => null,
                ]
            );
        }

        // Harga khusus PNK (lebih murah, promo pembukaan)
        $pnkPrices = [
            'CSK' => 7000,  // pusat 8000
            'DCS' => 40000, // pusat 45000
        ];

        foreach ($pnkPrices as $code => $price) {
            $service = Service::where('code', $code)->first();
            BranchServicePrice::updateOrCreate(
                [
                    'branch_id' => $pnk->id,
                    'service_id' => $service->id,
                    'effective_from' => now()->toDateString(),
                ],
                [
                    'price' => $price,
                    'effective_until' => null,
                ]
            );
        }
    }
}
