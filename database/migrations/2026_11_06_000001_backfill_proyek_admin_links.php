<?php

use App\Models\User;
use App\Models\Proyek;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Backfill: tautkan semua admin yang ada ke semua proyek yang ada
 * supaya data proyek (keuangan, dokumentasi, absensi, pekerja) langsung
 * terlihat oleh admin tanpa perlu assignment manual satu per satu.
 */
return new class extends Migration
{
    public function up(): void
    {
        $adminIds = User::where('role', 'admin')->pluck('id')->toArray();
        $proyekIds = Proyek::pluck('id')->toArray();

        if (empty($adminIds) || empty($proyekIds)) {
            return;
        }

        // syncWithoutDetaching untuk setiap proyek
        foreach ($proyekIds as $proyekId) {
            $existing = DB::table('proyek_admin')
                ->where('proyek_id', $proyekId)
                ->whereIn('user_id', $adminIds)
                ->pluck('user_id')
                ->toArray();

            $newIds = array_diff($adminIds, $existing);

            foreach ($newIds as $userId) {
                DB::table('proyek_admin')->insert([
                    'proyek_id' => $proyekId,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Tidak ada rollback untuk backfill
    }
};
