<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    protected $table = 'dokumentasis';

    protected $fillable = [
        'proyek_id', 'judul', 'kategori', 'file_path', 'tanggal', 'uploaded_by',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function pengunggah()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
