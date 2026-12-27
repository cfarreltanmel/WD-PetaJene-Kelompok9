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
    private const WIDTHS = [800, 640, 480];
    private const QUALITIES = [80, 65, 50, 35];
    private const THUMB_WIDTH = 300;
    private const TARGET_KB = 50;

    public function compressAndStore(UploadedFile $file): Photo
    {
        $info = @getimagesize($file->getRealPath());
        if ($info === false || ! in_array($info['mime'], self::ALLOWED, true)) {
            throw new RuntimeException('File harus berupa gambar JPEG, PNG, atau WebP yang valid.');
        }

        $image = $this->load($file->getRealPath(), $info['mime']);
        $image = $this->fixOrientation($image, $file->getRealPath(), $info['mime']);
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
        }

        $thumb = $this->encode($this->scaleTo($image, self::THUMB_WIDTH), $webp, 60);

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
