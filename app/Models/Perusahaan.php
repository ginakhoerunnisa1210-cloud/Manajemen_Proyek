<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $fillable = [
        'nama', 'jenis', 'logo_path', 'alamat', 'telepon', 'email', 'npwp', 'website', 'pic', 'keterangan', 'created_by',
    ];

    public function proyeks()
    {
        return $this->hasMany(Proyek::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
