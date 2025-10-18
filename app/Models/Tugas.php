<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Tugas extends Model
{
    protected $table = 'tugas';
    
    protected $fillable = [
        'mata_kuliah_id',
        'judul',
        'deskripsi',
        'deadline',
        'jam_deadline',
        'status',
        'prioritas'
    ];

    protected $casts = [
        'deadline' => 'date',
        'jam_deadline' => 'datetime:H:i',
    ];

    /**
     * Get the mata kuliah that owns the tugas.
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    /**
     * Get formatted deadline.
     */
    public function getDeadlineFormattedAttribute(): string
    {
        return $this->deadline->format('d M Y');
    }

    /**
     * Get deadline with time.
     */
    public function getDeadlineLengkapAttribute(): string
    {
        $deadline = $this->deadline->format('d M Y');
        if ($this->jam_deadline) {
            $deadline .= ' ' . Carbon::parse($this->jam_deadline)->format('H:i');
        }
        return $deadline;
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'belum_dikerjakan' => 'Belum Dikerjakan',
            'sedang_dikerjakan' => 'Sedang Dikerjakan',
            'selesai' => 'Selesai',
            default => 'Unknown'
        };
    }

    /**
     * Get priority label.
     */
    public function getPrioritasLabelAttribute(): string
    {
        return match($this->prioritas) {
            1 => 'Rendah',
            2 => 'Sedang',
            3 => 'Tinggi',
            default => 'Unknown'
        };
    }

    /**
     * Get priority color.
     */
    public function getPrioritasColorAttribute(): string
    {
        return match($this->prioritas) {
            1 => 'green',
            2 => 'yellow',
            3 => 'red',
            default => 'gray'
        };
    }

    /**
     * Check if deadline is approaching (within 3 days).
     */
    public function getIsDeadlineMendekatiAttribute(): bool
    {
        return $this->deadline->diffInDays(now()) <= 3 && $this->deadline->isFuture();
    }

    /**
     * Check if deadline is overdue.
     */
    public function getIsDeadlineTerlambatAttribute(): bool
    {
        return $this->deadline->isPast() && $this->status !== 'selesai';
    }

    /**
     * Scope for upcoming deadlines.
     */
    public function scopeDeadlineMendekati($query)
    {
        return $query->where('deadline', '<=', now()->addDays(3))
                    ->where('deadline', '>=', now())
                    ->where('status', '!=', 'selesai');
    }

    /**
     * Scope for overdue tasks.
     */
    public function scopeTerlambat($query)
    {
        return $query->where('deadline', '<', now())
                    ->where('status', '!=', 'selesai');
    }
}
