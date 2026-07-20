<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $fillable = ['user_id', 'kelas_id', 'nis', 'nisn', 'nama', 'tanggal_lahir', 'registered_at', 'jenis_kelamin', 'no_hp', 'alamat'];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'registered_at' => 'datetime',
    ];

    public function getTanggalLahirTextAttribute(): string
    {
        return $this->tanggal_lahir?->format('d/m/Y') ?? '-';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function presensis(): HasMany
    {
        return $this->hasMany(Presensi::class);
    }
}
