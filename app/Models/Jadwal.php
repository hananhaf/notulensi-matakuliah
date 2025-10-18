<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $fillable = [
        'mata_kuliah_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan'
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    /**
     * Relasi ke MataKuliah
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    /**
     * Relasi ke Notulensi
     */
    public function notulensis(): HasMany
    {
        return $this->hasMany(Notulensi::class);
    }

    /**
     * Accessor untuk format waktu yang lebih mudah dibaca
     */
    public function getWaktuAttribute(): string
    {
        return $this->jam_mulai->format('H:i') . ' - ' . $this->jam_selesai->format('H:i');
    }

    /**
     * Accessor untuk nama lengkap jadwal
     */
    public function getNamaLengkapAttribute(): string
    {
        return $this->mataKuliah->nama_matkul . ' - ' . $this->hari . ' ' . $this->waktu;
    }
}
