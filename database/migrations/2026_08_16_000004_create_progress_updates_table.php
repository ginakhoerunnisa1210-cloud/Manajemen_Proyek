<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AUDIT WAJIB (Tahap 7): sebelum migration ini dijalankan di project existing,
     * periksa apakah sudah ada tabel progress lain (mis. progress_harians,
     * project_progress, dll). Jika ADA, JANGAN buat tabel baru — sesuaikan
     * model/controller Progress untuk memakai tabel existing tersebut.
     * Tabel ini adalah asumsi default karena tidak ada project Laravel existing
     * yang di-upload untuk diaudit.
     */
    public function up(): void
    {
        Schema::create('progress_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedTinyInteger('rencana_percent');
            $table->unsignedTinyInteger('realisasi_percent');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_updates');
    }
};
