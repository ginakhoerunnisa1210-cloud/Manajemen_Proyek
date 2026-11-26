<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pekerja extends Model
{
    protected $fillable = [
        'nama', 'peran', 'no_telepon', 'proyek_id', 'foto_path', 'wajah_terdaftar', 'aktif',
        'tarif_harian',
    ];

    protected $casts = [
        'wajah_terdaftar' => 'boolean',
        'aktif' => 'boolean',
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function faceDescriptors()
    {
        return $this->hasMany(FaceDescriptor::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}
