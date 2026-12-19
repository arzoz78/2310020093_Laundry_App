<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('kasir_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('buka');
            $table->timestamp('tutup')->nullable();
            $table->decimal('kas_awal', 15, 2)->default(0);
            $table->decimal('kas_sistem', 15, 2)->default(0);
            $table->decimal('kas_fisik', 15, 2)->nullable();
            $table->decimal('selisih', 15, 2)->default(0);
            $table->string('status', 30)->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_sessions');
    }
};
