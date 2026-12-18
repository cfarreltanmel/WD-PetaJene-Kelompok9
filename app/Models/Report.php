<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'water_source_id', 'status', 'note', 'reporter_name',
        'photo_id', 'edit_token_hash', 'edit_expires_at',
        'idempotency_key', 'client_reported_at', 'flags_count', 'is_hidden',
        'created_at',
    ];

    protected $hidden = ['edit_token_hash'];

    protected function casts(): array
    {
        return [
            'edit_expires_at'    => 'datetime',
            'client_reported_at' => 'datetime',
            'flags_count'        => 'integer',
            'is_hidden'          => 'boolean',
        ];
    }

    public function waterSource(): BelongsTo
    {
        return $this->belongsTo(WaterSource::class);
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }

    public function flags(): HasMany
    {
        return $this->hasMany(ReportFlag::class);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false);
    }
}
