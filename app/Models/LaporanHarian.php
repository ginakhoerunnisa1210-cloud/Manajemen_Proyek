<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanHarian extends Model
{
    protected $table = 'laporan_harians';

    protected $fillable = [
        'proyek_id', 'tanggal', 'cuaca', 'jumlah_tenaga_kerja', 'progress_hari_ini',
        'tenaga_kerja', 'bahan', 'peralatan', 'pekerjaan', 'kendala',
        'pekerjaan_diperiksa', 'instruksi', 'catatan', 'foto', 'status', 'dibuat_oleh',
        'diperiksa_oleh', 'ttd_dibuat_path', 'ttd_diperiksa_path',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'foto' => 'array',
        'tenaga_kerja' => 'array',
        'bahan' => 'array',
        'peralatan' => 'array',
        'pekerjaan' => 'array',
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
