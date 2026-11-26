<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pekerjas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('peran')->nullable();
            $table->string('no_telepon')->nullable();
            $table->foreignId('proyek_id')->nullable()->constrained('proyeks')->nullOnDelete();
            $table->string('foto_path')->nullable();
            $table->boolean('wajah_terdaftar')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pekerjas');
    }
};
