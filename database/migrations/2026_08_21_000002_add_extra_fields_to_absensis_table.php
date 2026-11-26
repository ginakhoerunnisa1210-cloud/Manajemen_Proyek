<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Keterangan: alasan sakit / izin / catatan lain
            $table->string('keterangan')->nullable()->after('metode');

            // Foto snapshot dari kamera saat absensi wajah (path relatif storage)
            $table->string('foto_snapshot')->nullable()->after('keterangan');

            // Jam lembur dalam menit (dihitung otomatis dari jam_masuk / jam_keluar)
            $table->unsignedSmallInteger('menit_lembur')->default(0)->after('foto_snapshot');

            // Tarif harian pekerja — disalin dari profil pekerja saat absensi dibuat
            $table->unsignedBigInteger('tarif_harian')->default(0)->after('menit_lembur');

            // Tarif per jam lembur (default: 1.5× tarif_harian / 8 jam)
            $table->unsignedBigInteger('tarif_lembur_per_jam')->default(0)->after('tarif_harian');

            // Koordinat GPS opsional
            $table->decimal('latitude', 10, 7)->nullable()->after('tarif_lembur_per_jam');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn([
                'keterangan', 'foto_snapshot', 'menit_lembur',
                'tarif_harian', 'tarif_lembur_per_jam',
                'latitude', 'longitude',
            ]);
        });
    }
};
