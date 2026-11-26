<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_harians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('cuaca')->nullable();
            $table->unsignedInteger('jumlah_tenaga_kerja')->default(0);
            $table->text('progress_hari_ini')->nullable();
            $table->text('kendala')->nullable();
            $table->text('catatan')->nullable();
            $table->json('foto')->nullable();
            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_harians');
    }
};
