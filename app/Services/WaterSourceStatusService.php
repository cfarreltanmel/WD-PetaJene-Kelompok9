<?php

namespace App\Services;

use App\Models\WaterSource;

class WaterSourceStatusService
{
    /**
     * Status utama = status laporan terbaru yang tidak disembunyikan.
     */
    public function recalculate(WaterSource $source): WaterSource
    {
        $latest = $source->reports()
            ->visible()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        if ($latest) {
            $source->status = $latest->status;
            $source->status_updated_at = $latest->created_at;
            $source->save();
        }

        return $source->refresh();
    }
}
