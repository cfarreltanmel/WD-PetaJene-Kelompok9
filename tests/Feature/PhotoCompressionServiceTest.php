<?php

namespace Tests\Feature;

use App\Services\PhotoCompressionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PhotoCompressionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_foto_resolusi_besar_berhasil_dikompres(): void
    {
        Storage::fake('public');

        $photo = app(PhotoCompressionService::class)
            ->compressAndStore(UploadedFile::fake()->image('kamera.jpg', 4000, 3000));

        $this->assertLessThanOrEqual(50, $photo->compressed_size_kb);
        Storage::disk('public')->assertExists($photo->path);
        Storage::disk('public')->assertExists($photo->thumb_path);
    }

    public function test_file_yang_bukan_gambar_ditolak(): void
    {
        $this->expectException(RuntimeException::class);

        app(PhotoCompressionService::class)
            ->compressAndStore(UploadedFile::fake()->create('palsu.jpg', 10, 'image/jpeg'));
    }
}
