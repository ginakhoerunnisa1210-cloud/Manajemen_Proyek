<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->foreignId('pekerja_id')->nullable()->after('id')
                ->constrained('pekerjas')->nullOnDelete();
            $table->enum('metode', ['manual', 'face_recognition'])->default('manual')->after('status');
        });

        // Cegah absensi wajah dobel untuk pekerja yang sama pada tanggal yang sama.
        // Hanya berlaku ketika pekerja_id terisi (absensi manual dengan nama bebas tidak terpengaruh).
        Schema::table('absensis', function (Blueprint $table) {
            $table->unique(['pekerja_id', 'tanggal'], 'absensis_pekerja_tanggal_unique');
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropUnique('absensis_pekerja_tanggal_unique');
            $table->dropConstrainedForeignId('pekerja_id');
            $table->dropColumn('metode');
        });
    }
};
