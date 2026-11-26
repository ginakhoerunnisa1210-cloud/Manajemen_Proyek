<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $fillable = [
        'kode_proyek', 'nama', 'klien', 'perusahaan_id', 'lokasi', 'latitude', 'longitude',
        'nilai_kontrak', 'tanggal_mulai', 'tanggal_selesai', 'status', 'progress_percent',
        'project_manager_id', 'deskripsi',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'nilai_kontrak' => 'decimal:2',
    ];

    public function admins()
    {
        return $this->belongsToMany(User::class, 'proyek_admin');
    }

    public function projectManager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function pekerjas()
    {
        return $this->hasMany(Pekerja::class);
    }

    public function rabItems()
    {
        return $this->hasMany(RabItem::class);
    }

    public function progressUpdates()
    {
        return $this->hasMany(ProgressUpdate::class)->orderBy('tanggal');
    }

    public function keuanganTransaksis()
    {
        return $this->hasMany(KeuanganTransaksi::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function laporanHarians()
    {
        return $this->hasMany(LaporanHarian::class);
    }

    public function dokumentasis()
    {
        return $this->hasMany(Dokumentasi::class);
    }

    public function rabCutFillItems()
    {
        return $this->hasMany(RabCutFillItem::class);
    }

    public function rabBobotMingguan()
    {
        return $this->hasMany(RabBobotMingguan::class);
    }

    public function rabMingguProyek()
    {
        return $this->hasMany(RabMingguProyek::class)->orderBy('minggu_ke');
    }

    public function totalRab()
    {
        return $this->rabItems()->sum('jumlah');
    }
}
