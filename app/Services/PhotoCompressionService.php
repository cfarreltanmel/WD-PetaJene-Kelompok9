<?php

namespace App\Services;

use App\Models\Photo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PhotoCompressionService
{
    private const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];
    private const MAX_SIDE = 1200;          // sisi terpanjang segera setelah decode
    private const WIDTHS = [800, 640, 480];
    private const QUALITIES = [80, 65, 50, 35];
    private const THUMB_WIDTH = 300;
    private const TARGET_KB = 50;
    private const MEMORY_CEILING = 512 * 1024 * 1024;

    public function compressAndStore(UploadedFile $file): Photo
    {
        $path = $file->getRealPath();
        $info = @getimagesize($path);
        if ($info === false || ! in_array($info['mime'], self::ALLOWED, true)) {
            throw new RuntimeException('File harus berupa gambar JPEG, PNG, atau WebP yang valid.');
        }

        $this->ensureMemory((int) $info[0], (int) $info[1]);

        // Decode, kecilkan dulu, lalu lepas gambar resolusi penuh sebelum proses lain
        $decoded = $this->load($path, $info['mime']);
        $image = $this->scaleToMaxSide($decoded, self::MAX_SIDE);
        unset($decoded);

        $image = $this->fixOrientation($image, $path, $info['mime']);
        $image = $this->flattenOnWhite($image);

        $webp = $this->supportsWebp();

        // Perkecil bertahap sampai < 50 KB (re-encode otomatis membuang EXIF/GPS)
        $main = '';
        foreach (self::WIDTHS as $width) {
            $scaled = $this->scaleTo($image, $width);
            foreach (self::QUALITIES as $quality) {
                $main = $this->encode($scaled, $webp, $quality);
                if (strlen($main) <= self::TARGET_KB * 1024) {
                    break 2;
                }
            }
            unset($scaled);
        }

        $thumb = $this->encode($this->scaleTo($image, self::THUMB_WIDTH), $webp, 60);
        unset($image);

        $id = (string) Str::uuid();
        $ext = $webp ? 'webp' : 'jpg';
        $disk = Storage::disk('public');
        $disk->put("photos/{$id}.{$ext}", $main);
        $disk->put("photos/{$id}_thumb.{$ext}", $thumb);

        $photo = new Photo([
            'path'               => "photos/{$id}.{$ext}",
            'thumb_path'         => "photos/{$id}_thumb.{$ext}",
            'mime_type'          => $webp ? 'image/webp' : 'image/jpeg',
            'original_size_kb'   => (int) ceil($file->getSize() / 1024),
            'compressed_size_kb' => (int) ceil(strlen($main) / 1024),
            'thumb_size_kb'      => (int) ceil(strlen($thumb) / 1024),
            'expires_at'         => now()->addDay(), // dibersihkan jika tidak dilampirkan ke laporan
        ]);
        $photo->id = $id;
        $photo->save();

        return $photo;
    }

    public function deletePhoto(Photo $photo): void
    {
        Storage::disk('public')->delete([$photo->path, $photo->thumb_path]);
        $photo->delete();
    }

    /**
     * GD men-decode foto penuh (4 byte per piksel). Pastikan memori cukup,
     * naikkan batas seperlunya (maks 512 MB), atau tolak dengan pesan jelas.
     */
    private function ensureMemory(int $width, int $height): void
    {
        $limit = $this->memoryLimitBytes();
        if ($limit === -1) {
            return;
        }

        $required = memory_get_usage(true) + (int) ($width * $height * 4 * 1.3) + 24 * 1024 * 1024;
        if ($required <= $limit) {
            return;
        }

        if ($required <= self::MEMORY_CEILING) {
            ini_set('memory_limit', (string) $required);

            return;
        }

        throw new RuntimeException('Resolusi foto terlalu besar. Kurangi resolusi kamera atau pilih foto lain.');
    }

    private function memoryLimitBytes(): int
    {
        $value = trim((string) ini_get('memory_limit'));
        if ($value === '' || $value === '-1') {
            return -1;
        }

        $number = (int) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }

    private function load(string $path, string $mime): \GdImage
    {
        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png'  => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
        };

        if (! $image) {
            throw new RuntimeException('Gambar tidak bisa dibaca. Coba foto lain.');
        }

        return $image;
    }

    private function scaleToMaxSide(\GdImage $image, int $maxSide): \GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $longest = max($w, $h);

        if ($longest <= $maxSide) {
            return $image;
        }

        $ratio = $maxSide / $longest;

        return imagescale($image, (int) round($w * $ratio), (int) round($h * $ratio)) ?: $image;
    }

    private function fixOrientation(\GdImage $image, string $path, string $mime): \GdImage
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? (imagerotate($image, $angle, 0) ?: $image) : $image;
    }

    private function flattenOnWhite(\GdImage $image): \GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $canvas = imagecreatetruecolor($w, $h);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $image, 0, 0, 0, 0, $w, $h);

        return $canvas;
    }

    private function scaleTo(\GdImage $image, int $maxWidth): \GdImage
    {
        if (imagesx($image) <= $maxWidth) {
            return $image;
        }

        return imagescale($image, $maxWidth) ?: $image;
    }

    private function supportsWebp(): bool
    {
        return function_exists('imagewebp') && (gd_info()['WebP Support'] ?? false);
    }

    private function encode(\GdImage $image, bool $webp, int $quality): string
    {
        ob_start();
        $webp ? imagewebp($image, null, $quality) : imagejpeg($image, null, $quality);

        return (string) ob_get_clean();
    }
}
