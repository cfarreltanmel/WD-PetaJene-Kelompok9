<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\WaterSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanStoreTest extends TestCase
{
    use RefreshDatabase;

    private function makeSource(string $status = 'keruh'): WaterSource
    {
        return WaterSource::create([
            'name' => 'Sumur Uji', 'type' => 'sumur', 'dusun' => 'Dusun Uji',
            'desa' => 'Desa Ampekale', 'kabupaten' => 'Maros', 'distance_m' => 500,
            'landmark' => 'Dekat masjid', 'status' => $status,
            'status_updated_at' => now()->subDay(),
        ]);
    }

    public function test_laporan_tersimpan_dan_status_utama_diperbarui(): void
    {
        $source = $this->makeSource('keruh');

        $this->post(route('lapor.store'), [
            'water_source_id' => $source->id,
            'status'          => 'jernih',
            'note'            => 'Sudah jernih lagi',
            'reporter_name'   => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'water_source_id' => $source->id,
            'status'          => 'jernih',
            'reporter_name'   => 'Warga',
        ]);

        $source->refresh();
        $this->assertSame('jernih', $source->status);
        $this->assertTrue($source->status_updated_at->gt(now()->subMinute()));
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $source = $this->makeSource();

        $this->post(route('lapor.store'), [
            'water_source_id' => $source->id,
            'status'          => 'basah',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_foto_dikompres_dan_dilampirkan_ke_laporan(): void
    {
        Storage::fake('public');
        $source = $this->makeSource();

        $this->post(route('lapor.store'), [
            'water_source_id' => $source->id,
            'status'          => 'aktif',
            'photo'           => UploadedFile::fake()->image('air.jpg', 1600, 1200),
        ])->assertRedirect();

        $photo = Report::firstOrFail()->photo;
        $this->assertNotNull($photo);
        Storage::disk('public')->assertExists($photo->path);
        Storage::disk('public')->assertExists($photo->thumb_path);
        $this->assertLessThanOrEqual(50, $photo->compressed_size_kb);
        $this->assertNull($photo->expires_at);
    }
}
