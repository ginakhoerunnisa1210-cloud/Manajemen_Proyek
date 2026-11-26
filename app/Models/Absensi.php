<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensis';

    protected $fillable = [
        'proyek_id', 'pekerja_id', 'nama_pekerja', 'peran', 'tanggal', 'status',
        'jam_masuk', 'jam_keluar', 'metode',
        'keterangan', 'foto_snapshot', 'menit_lembur',
        'tarif_harian', 'tarif_lembur_per_jam',
        'latitude', 'longitude',
    ];

    protected $casts = [
        'tanggal'           => 'date',
        'menit_lembur'      => 'integer',
        'tarif_harian'      => 'integer',
        'tarif_lembur_per_jam' => 'integer',
        'latitude'          => 'float',
        'longitude'         => 'float',
    ];

    // ── Relations ────────────────────────────────────────────────
    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class);
    }

    // ── Accessors ────────────────────────────────────────────────

    /** Jam lembur dalam format "1j 30m" atau "30m" */
    public function getLemburLabelAttribute(): string
    {
        if ($this->menit_lembur <= 0) return '-';
        $jam  = intdiv($this->menit_lembur, 60);
        $menit = $this->menit_lembur % 60;
        return ($jam > 0 ? "{$jam}j " : '') . ($menit > 0 ? "{$menit}m" : '');
    }

    /** Total upah lembur dalam rupiah */
    public function getUpahLemburAttribute(): int
    {
        if ($this->menit_lembur <= 0 || $this->tarif_lembur_per_jam <= 0) return 0;
        return (int) round($this->tarif_lembur_per_jam * ($this->menit_lembur / 60));
    }

    /** Total upah hari ini = tarif_harian + upah_lembur */
    public function getUpahHariIniAttribute(): int
    {
        return ($this->status === 'hadir' ? $this->tarif_harian : 0) + $this->upah_lembur;
    }

    // ── Helpers ──────────────────────────────────────────────────

    /**
     * Hitung menit lembur dari jam masuk/keluar.
     * Aturan: jam kerja normal = 8 jam. Lebih dari itu = lembur.
     * Jam kerja dihitung dari jam_masuk; jika jam_masuk null diasumsikan 08:00.
     */
    public static function hitungMenitLembur(?string $jamMasuk, ?string $jamKeluar): int
    {
        if (! $jamKeluar) return 0;

        $masuk  = \Carbon\Carbon::parse($jamMasuk  ?? '08:00:00');
        $keluar = \Carbon\Carbon::parse($jamKeluar);

        if ($keluar <= $masuk) return 0;

        $totalMenit = $masuk->diffInMinutes($keluar);
        $normalMenit = 8 * 60; // 8 jam kerja normal

        return max(0, $totalMenit - $normalMenit);
    }
}
