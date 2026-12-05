<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['code' => 'CASH', 'name' => 'Tunai', 'type' => 'cash'],
            ['code' => 'QRIS', 'name' => 'QRIS', 'type' => 'qris'],
            ['code' => 'TF', 'name' => 'Transfer Bank', 'type' => 'transfer'],
            ['code' => 'EWALLET', 'name' => 'E-Wallet', 'type' => 'ewallet'],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(['code' => $method['code']], $method);
        }
    }
}
