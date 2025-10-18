<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notulensi extends Model
{
    protected $fillable = [
        'jadwal_id',
        'tanggal_kuliah',
        'judul',
        'isi'
    ];

    protected $casts = [
        'tanggal_kuliah' => 'date',
    ];

    /**
     * Relasi ke Jadwal
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /**
     * Relasi ke MataKuliah melalui Jadwal
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id', 'id')
            ->through('jadwal');
    }

    /**
     * Accessor untuk format tanggal yang lebih mudah dibaca
     */
    public function getTanggalFormattedAttribute(): string
    {
        return $this->tanggal_kuliah->format('d F Y');
    }

    /**
     * Scope untuk notulensi terbaru
     */
    public function scopeTerbaru($query)
    {
        return $query->orderBy('tanggal_kuliah', 'desc')
                    ->orderBy('created_at', 'desc');
    }
}
