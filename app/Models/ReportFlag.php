<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportFlag extends Model
{
    protected $fillable = ['report_id', 'reason', 'flagger_hash'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
