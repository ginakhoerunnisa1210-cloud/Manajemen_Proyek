<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ubah rab_bobot_mingguan:
 *  - Ganti nama kolom bobot_minggu_ini → realisasi
 *  - Tambah kolom rencana (% yang direncanakan PM di awal)
 *  - Tambah tabel rab_minggu_proyek untuk metadata per minggu (tanggal, label, is_libur)
 */
return new class extends Migration
{
    public function up(): void
    {
        // Metadata per minggu (tanggal, libur) — satu baris per minggu per proyek
        Schema::create('rab_minggu_proyek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete();
            $table->unsignedSmallInteger('minggu_ke');
            $table->date('tanggal_mulai');   // Senin awal minggu
            $table->string('label', 10)->default(''); // "M1", "M2", ...
            $table->boolean('is_libur')->default(false);
            $table->timestamps();
            $table->unique(['proyek_id', 'minggu_ke']);
        });

        // Tambah kolom rencana & realisasi (rename bobot_minggu_ini → realisasi)
        Schema::table('rab_bobot_mingguan', function (Blueprint $table) {
            $table->decimal('rencana', 7, 2)->default(0)->after('bobot_pekerjaan');
            $table->decimal('realisasi', 7, 2)->default(0)->after('rencana');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rab_minggu_proyek');
        Schema::table('rab_bobot_mingguan', function (Blueprint $table) {
            $table->dropColumn(['rencana', 'realisasi']);
        });
    }
};
