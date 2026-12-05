<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 10, Balikpapan',
                'type' => 'regular',
                'notes' => 'Pelanggan langganan kiloan',
            ],
            [
                'name' => 'Siti Aminah',
                'phone' => '081298765432',
                'address' => 'Jl. Sudirman No. 5, Samarinda',
                'type' => 'member',
                'notes' => 'Suka cuci sepatu',
            ],
            [
                'name' => 'CV Maju Jaya',
                'phone' => '0541123456',
                'address' => 'Jl. Gajah Mada No. 20, Samarinda',
                'type' => 'corporate',
                'notes' => 'Order seragam kantor rutin tiap bulan',
            ],
            [
                'name' => 'Andi Wijaya',
                'phone' => '085612345678',
                'address' => 'Jl. Diponegoro No. 8, Pontianak',
                'type' => 'regular',
                'notes' => null,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(['phone' => $customer['phone']], $customer);
        }
    }
}
