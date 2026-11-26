<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rab_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete();
            $table->string('kategori');
            $table->string('uraian_pekerjaan');
            $table->decimal('volume', 14, 2)->default(0);
            $table->string('satuan', 20)->nullable();
            $table->decimal('harga_satuan', 18, 2)->default(0);
            $table->decimal('jumlah', 18, 2)->storedAs('volume * harga_satuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rab_items');
    }
};
