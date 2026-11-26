<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RabCutFillItem extends Model
{
    protected $table = 'rab_cut_fill_items';

    protected $fillable = [
        'proyek_id',
        'kelompok',
        'nama_kelompok',
        'uraian_pekerjaan',
        'qty',
        'satuan',
        'harga_satuan',
    ];

    protected $casts = [
        'qty'          => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'jumlah'       => 'decimal:2',
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }
}
