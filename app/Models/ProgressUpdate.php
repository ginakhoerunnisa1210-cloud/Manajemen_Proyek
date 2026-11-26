<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressUpdate extends Model
{
    protected $fillable = [
        'proyek_id', 'tanggal', 'rencana_percent', 'realisasi_percent', 'keterangan', 'created_by',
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
