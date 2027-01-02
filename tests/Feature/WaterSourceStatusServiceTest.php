<?php

namespace Tests\Feature;

use App\Models\WaterSource;
use App\Services\WaterSourceStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WaterSourceStatusServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeSource(string $status = 'aktif'): WaterSource
    {
        return WaterSource::create([
            'name' => 'Sumur Uji', 'type' => 'sumur', 'dusun' => 'Dusun Uji',
            'desa' => 'Desa Ampekale', 'kabupaten' => 'Maros', 'distance_m' => 500,
            'landmark' => 'Dekat masjid', 'status' => $status,
            'status_updated_at' => now(),
        ]);
    }

    public function test_konfirmasi_tidak_menghitung_laporan_tersembunyi(): void
    {
        $source = $this->makeSource('aktif');
        $source->reports()->create(['status' => 'aktif', 'reporter_name' => 'A']);
        $source->reports()->create(['status' => 'aktif', 'reporter_name' => 'B', 'is_hidden' => true]);

        $this->assertSame(1, $source->confirmations_count);
    }

    public function test_is_stale_bergantung_pada_umur_data(): void
    {
        $source = $this->makeSource();
        $this->assertFalse($source->is_stale);

        $source->status_updated_at = now()->subHours(25);
        $this->assertTrue($source->is_stale);

        $source->status_updated_at = null;
        $this->assertTrue($source->is_stale);
    }

    public function test_tanpa_laporan_terlihat_data_ditandai_lama(): void
    {
        $source = $this->makeSource('aktif');
        $report = $source->reports()->create(['status' => 'jernih', 'reporter_name' => 'Warga']);

        $service = app(WaterSourceStatusService::class);

        $updated = $service->recalculate($source);
        $this->assertSame('jernih', $updated->status);
        $this->assertFalse($updated->is_stale);

        $report->update(['is_hidden' => true]);
        $updated = $service->recalculate($source->fresh());

        $this->assertNull($updated->status_updated_at);
        $this->assertTrue($updated->is_stale);
    }
}
