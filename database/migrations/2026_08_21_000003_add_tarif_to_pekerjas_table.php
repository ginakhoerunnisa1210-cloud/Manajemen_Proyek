<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->unsignedBigInteger('tarif_harian')->default(0)->after('aktif')
                ->comment('Upah harian dalam rupiah');
        });
    }

    public function down(): void
    {
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->dropColumn('tarif_harian');
        });
    }
};
