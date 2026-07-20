<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    protected $fillable = [
        'sesi_presensi_id',
        'siswa_id',
        'status',
        'waktu_presensi',
        'latitude',
        'longitude',
        'jarak_meter',
        'keterangan',
    ];

    protected $casts = [
        'waktu_presensi' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function sesiPresensi(): BelongsTo
    {
        return $this->belongsTo(SesiPresensi::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
