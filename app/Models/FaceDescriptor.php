<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaceDescriptor extends Model
{
    protected $fillable = [
        'pekerja_id', 'descriptor',
    ];

    protected $casts = [
        'descriptor' => 'array',
    ];

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class);
    }
}
