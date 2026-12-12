<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterSource extends Model
{
    protected $fillable = [
        'name', 'type', 'dusun', 'desa', 'kabupaten',
        'distance_m', 'landmark', 'status', 'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'status_updated_at' => 'datetime',
            'distance_m'        => 'integer',
        ];
    }
}
