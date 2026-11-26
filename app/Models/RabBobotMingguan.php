<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RabBobotMingguan extends Model
{
    protected $table = 'rab_bobot_mingguan';

    protected $fillable = [
        'rab_item_id',
        'proyek_id',
        'minggu_ke',
        'tanggal_minggu',
        'bobot_pekerjaan',
        'rencana',
        'realisasi',
    ];

    protected $casts = [
        'tanggal_minggu'  => 'date',
        'bobot_pekerjaan' => 'decimal:2',
        'rencana'         => 'decimal:2',
        'realisasi'       => 'decimal:2',
    ];

    public function rabItem()
    {
        return $this->belongsTo(RabItem::class);
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }
}
