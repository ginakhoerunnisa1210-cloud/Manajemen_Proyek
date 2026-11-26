<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rab_bobot_mingguan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rab_item_id')->constrained('rab_items')->cascadeOnDelete();
            $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete();
            $table->unsignedSmallInteger('minggu_ke');    // 1, 2, 3, ...
            $table->date('tanggal_minggu');               // Senin awal minggu
            $table->decimal('bobot_pekerjaan', 7, 2)->default(0);  // % bobot item ini dari total (auto-hitung)
            $table->decimal('bobot_minggu_ini', 7, 2)->default(0); // % progress minggu ini (di-input PM)
            $table->timestamps();

            $table->unique(['rab_item_id', 'minggu_ke'], 'unique_bobot_per_item_minggu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rab_bobot_mingguan');
    }
};
