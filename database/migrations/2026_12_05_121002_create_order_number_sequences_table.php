<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel counter untuk nomor nota per prefix per hari.
        // Dipakai OrderNumberGenerator dengan SELECT ... FOR UPDATE (row lock)
        // supaya nomor tidak duplikat saat request bersamaan.
        Schema::create('order_number_sequences', function (Blueprint $table) {
            $table->string('prefix', 30)->primary(); // LDR-BJM-20261205-
            $table->unsignedBigInteger('sequence')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_number_sequences');
    }
};
