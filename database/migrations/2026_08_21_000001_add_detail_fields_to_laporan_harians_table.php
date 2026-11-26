<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            $table->json('tenaga_kerja')->nullable()->after('jumlah_tenaga_kerja');
            $table->json('bahan')->nullable()->after('tenaga_kerja');
            $table->json('peralatan')->nullable()->after('bahan');
            $table->json('pekerjaan')->nullable()->after('peralatan');
            $table->text('pekerjaan_diperiksa')->nullable()->after('kendala');
            $table->text('instruksi')->nullable()->after('pekerjaan_diperiksa');
            $table->string('diperiksa_oleh')->nullable()->after('dibuat_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            $table->dropColumn([
                'tenaga_kerja', 'bahan', 'peralatan', 'pekerjaan',
                'pekerjaan_diperiksa', 'instruksi', 'diperiksa_oleh',
            ]);
        });
    }
};
