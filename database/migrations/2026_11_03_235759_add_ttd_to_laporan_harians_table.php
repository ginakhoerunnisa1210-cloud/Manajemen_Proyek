<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            $table->string('ttd_dibuat_path')->nullable()->after('diperiksa_oleh');
            $table->string('ttd_diperiksa_path')->nullable()->after('ttd_dibuat_path');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            $table->dropColumn(['ttd_dibuat_path', 'ttd_diperiksa_path']);
        });
    }
};
