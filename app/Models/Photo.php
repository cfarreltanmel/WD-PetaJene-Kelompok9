<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasUuids;

    protected $fillable = [
        'path', 'thumb_path', 'mime_type',
        'original_size_kb', 'compressed_size_kb', 'thumb_size_kb', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
}
