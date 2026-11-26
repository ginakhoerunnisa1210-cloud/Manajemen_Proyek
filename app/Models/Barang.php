<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama', 'kategori', 'satuan', 'stok', 'stok_minimum', 'lokasi_gudang',
    ];

    public function mutasis()
    {
        return $this->hasMany(BarangMutasi::class);
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
