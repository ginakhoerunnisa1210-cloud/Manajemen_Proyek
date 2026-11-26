<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RabMingguProyek extends Model
{
    protected $table = 'rab_minggu_proyek';

    protected $fillable = [
        'proyek_id',
        'minggu_ke',
        'tanggal_mulai',
        'label',
        'is_libur',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'is_libur'      => 'boolean',
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function bobotItems()
    {
        return $this->hasMany(RabBobotMingguan::class, 'minggu_ke', 'minggu_ke')
                    ->where('proyek_id', $this->proyek_id);
    }
}
