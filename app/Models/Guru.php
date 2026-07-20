<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $fillable = ['user_id', 'nip', 'nama', 'tanggal_lahir', 'jenis_kelamin', 'no_hp', 'alamat'];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function getTanggalLahirTextAttribute(): string
    {
        return $this->tanggal_lahir?->format('d/m/Y') ?? '-';
    }

    public function getMapelListAttribute(): string
    {
        $jadwals = $this->relationLoaded('jadwals')
            ? $this->jadwals
            : $this->jadwals()->with('mataPelajaran')->get();

        return $jadwals
            ->pluck('mataPelajaran.nama')
            ->filter()
            ->unique()
            ->sort()
            ->join(', ') ?: '-';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function sesiPresensis(): HasMany
    {
        return $this->hasMany(SesiPresensi::class);
    }
}
