<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeuanganTransaksi extends Model
{
    protected $table = 'keuangan_transaksis';

    protected $fillable = [
        'proyek_id', 'jenis', 'kategori', 'jumlah', 'tanggal', 'keterangan', 'created_by',
        'foto_nota_path', 'nama_toko', 'ocr_raw_text',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
