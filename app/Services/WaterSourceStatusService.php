<?php

namespace App\Services;

use App\Models\WaterSource;

class WaterSourceStatusService
{
    /**
     * Status utama = status laporan terbaru yang tidak disembunyikan.
     * Bila tidak ada laporan terlihat, status lama dipertahankan tetapi waktu update
     * dikosongkan agar ditandai "Data lama" (is_stale) dan bukan terlihat segar.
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
        } else {
            $source->status_updated_at = null;
        }

        $source->save();

        return $source->refresh();
    }
}
