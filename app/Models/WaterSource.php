<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WaterSource extends Model
{
    // Nilai status yang disepakati (sesuai 6 chip di form lapor pada wireframe).
    // Kejernihan TIDAK disimpan terpisah, diturunkan dari status (lihat getClarityLabelAttribute).
    public const STATUSES = ['aktif', 'jernih', 'keruh', 'menipis', 'mengering', 'habis'];

    protected $fillable = [
        'name', 'type', 'dusun', 'desa', 'kabupaten',
        'distance_m', 'landmark', 'latitude', 'longitude', 'queue_info',
        'status', 'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'status_updated_at' => 'datetime',
            'distance_m'        => 'integer',
            'latitude'          => 'float',
            'longitude'         => 'float',
        ];
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // Kejernihan diturunkan dari status
    public function getClarityLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif', 'jernih' => 'Jernih (Layak konsumsi/MCK)',
            'keruh'           => 'Keruh (Tidak layak konsumsi)',
            default           => '-',
        };
    }

    // "Dikonfirmasi oleh N warga": laporan 24 jam terakhir dgn status sama seperti status saat ini
    public function getConfirmationsCountAttribute(): int
    {
        return $this->reports()
            ->where('is_hidden', false)
            ->where('status', $this->status)
            ->where('created_at', '>=', now()->subDay())
            ->count();
    }

    public function getIsStaleAttribute(): bool
    {
        return ! $this->status_updated_at || $this->status_updated_at->lt(now()->subHours(24));
    }
}
