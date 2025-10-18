<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class MataKuliah extends Model
{
    protected $fillable = [
        'nama_matkul',
        'nama_dosen',
        'sks',
        'semester'
    ];

    /**
     * Relasi ke Jadwal
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    /**
     * Relasi ke Notulensi melalui Jadwal
     */
    public function notulensis(): HasManyThrough
    {
        return $this->hasManyThrough(Notulensi::class, Jadwal::class);
    }

    /**
     * Relasi ke Tugas
     */
    public function tugass(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }
}
