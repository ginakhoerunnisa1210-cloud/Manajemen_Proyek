<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rab_cut_fill_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete();
            // Kelompok pekerjaan: I=Persiapan, II=Pengukuran, III=Cut and Fill, IV=Retaining Wall
            $table->string('kelompok');        // e.g. "I", "II", "III", "IV"
            $table->string('nama_kelompok');   // e.g. "PEK. PERSIAPAN"
            $table->string('uraian_pekerjaan');
            $table->decimal('qty', 14, 2)->default(0);
            $table->string('satuan', 20)->nullable();
            $table->decimal('harga_satuan', 18, 2)->default(0);
            $table->decimal('jumlah', 18, 2)->storedAs('qty * harga_satuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rab_cut_fill_items');
    }
};
