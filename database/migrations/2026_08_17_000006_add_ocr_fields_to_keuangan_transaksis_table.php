<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keuangan_transaksis', function (Blueprint $table) {
            $table->string('foto_nota_path')->nullable()->after('keterangan');
            $table->string('nama_toko')->nullable()->after('foto_nota_path');
            $table->text('ocr_raw_text')->nullable()->after('nama_toko');
        });
    }

    public function down(): void
    {
        Schema::table('keuangan_transaksis', function (Blueprint $table) {
            $table->dropColumn(['foto_nota_path', 'nama_toko', 'ocr_raw_text']);
        });
    }
};
