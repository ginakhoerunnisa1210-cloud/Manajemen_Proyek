<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMutasi extends Model
{
    protected $table = 'barang_mutasis';

    protected $fillable = [
        'barang_id', 'proyek_id', 'jenis', 'jumlah', 'tanggal', 'keterangan', 'created_by',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
