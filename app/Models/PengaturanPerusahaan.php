<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPerusahaan extends Model
{
    protected $table = 'pengaturan_perusahaans';

    protected $fillable = [
        'nama_perusahaan', 'npwp', 'alamat', 'email', 'telepon', 'logo_path',
    ];

    // Singleton accessor
    public static function current(): self
    {
        return static::first() ?? static::create(['nama_perusahaan' => 'Perusahaan Anda']);
    }
}
