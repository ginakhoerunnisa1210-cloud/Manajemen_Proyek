<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RabItem extends Model
{
    protected $table = 'rab_items';

    protected $fillable = [
        'proyek_id', 'kategori', 'uraian_pekerjaan', 'volume', 'satuan', 'harga_satuan',
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }
}
