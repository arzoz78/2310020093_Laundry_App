<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $ownerRole   = Role::where('name', 'owner')->first();
        $adminRole   = Role::where('name', 'admin_cabang')->first();
        $kasirRole   = Role::where('name', 'kasir')->first();
        $operatorRole= Role::where('name', 'operator')->first();
        $keuanganRole= Role::where('name', 'keuangan')->first();

        $bjm = Branch::where('code', 'BJM')->first();
        $smd = Branch::where('code', 'SMD')->first();
        $pnk = Branch::where('code', 'PNK')->first();

        // Owner: akses semua cabang
        $owner = User::updateOrCreate(
            ['email' => 'owner@laundry.test'],
            [
                'name' => 'Pemilik Usaha',
                'password' => Hash::make('password'),
                'role_id' => $ownerRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $owner->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
            $smd->id => ['is_default' => false],
            $pnk->id => ['is_default' => false],
        ]);

        // Admin Cabang BJM
        $adminA = User::updateOrCreate(
            ['email' => 'admin.bjm@laundry.test'],
            [
                'name' => 'Admin Balikpapan',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $adminA->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
        ]);

        // Kasir Cabang BJM
        $kasirA = User::updateOrCreate(
            ['email' => 'kasir.bjm@laundry.test'],
            [
                'name' => 'Kasir Balikpapan',
                'password' => Hash::make('password'),
                'role_id' => $kasirRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $kasirA->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
        ]);

        // Kasir Cabang SMD
        $kasirB = User::updateOrCreate(
            ['email' => 'kasir.smd@laundry.test'],
            [
                'name' => 'Kasir Samarinda',
                'password' => Hash::make('password'),
                'role_id' => $kasirRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $kasirB->branches()->syncWithoutDetaching([
            $smd->id => ['is_default' => true],
        ]);

        // Operator Cabang BJM
        $opA = User::updateOrCreate(
            ['email' => 'operator.bjm@laundry.test'],
            [
                'name' => 'Operator Balikpapan',
                'password' => Hash::make('password'),
                'role_id' => $operatorRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $opA->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
        ]);

        // Admin Cabang PNK (cabang ketiga)
        $adminC = User::updateOrCreate(
            ['email' => 'admin.pnk@laundry.test'],
            [
                'name' => 'Admin Pontianak',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $adminC->branches()->syncWithoutDetaching([
            $pnk->id => ['is_default' => true],
        ]);

        // Kasir Cabang PNK
        $kasirC = User::updateOrCreate(
            ['email' => 'kasir.pnk@laundry.test'],
            [
                'name' => 'Kasir Pontianak',
                'password' => Hash::make('password'),
                'role_id' => $kasirRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $kasirC->branches()->syncWithoutDetaching([
            $pnk->id => ['is_default' => true],
        ]);

        // Operator Cabang PNK
        $opC = User::updateOrCreate(
            ['email' => 'operator.pnk@laundry.test'],
            [
                'name' => 'Operator Pontianak',
                'password' => Hash::make('password'),
                'role_id' => $operatorRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $opC->branches()->syncWithoutDetaching([
            $pnk->id => ['is_default' => true],
        ]);

        // Keuangan (akses semua cabang untuk laporan)
        $keuangan = User::updateOrCreate(
            ['email' => 'keuangan@laundry.test'],
            [
                'name' => 'Staf Keuangan',
                'password' => Hash::make('password'),
                'role_id' => $keuanganRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $keuangan->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
            $smd->id => ['is_default' => false],
            $pnk->id => ['is_default' => false],
        ]);
    }
}
