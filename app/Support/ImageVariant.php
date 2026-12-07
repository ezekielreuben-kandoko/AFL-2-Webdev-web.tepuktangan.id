<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageVariant
{
    public const THUMBNAIL_WIDTH = 600;

    public const FEATURE_WIDTH = 1200;

    public const COVER_WIDTH = 800;

    public const DRIVE_MAX_BYTES = 100000;

    private const MIN_WIDTH = 320;

    private const WEBP_QUALITIES = [75, 70, 65, 60, 55, 50, 45, 40];

    public static function publicUrl(string $path): ?string
    {
        return Storage::disk('public')->exists($path) ? asset('storage/'.$path) : null;
    }

    public static function googleDriveUrl(string $driveId, int $width): string
    {
        return 'https://lh3.googleusercontent.com/d/'.$driveId.'=w'.$width;
    }

    /**
     * URL gambar Drive: file WebP lokal kalau sudah dikompres, kalau belum langsung dari Google.
     */
    public static function driveUrl(string $driveId, int $width): string
    {
        return self::publicUrl(self::driveCachePath($driveId, $width))
            ?? self::googleDriveUrl($driveId, $width);
    }

    public static function driveCachePath(string $driveId, int $width): string
    {
        return 'drive/'.$driveId.'-w'.$width.'.webp';
    }

    /**
     * Kompres gambar jadi WebP maksimal DRIVE_MAX_BYTES lalu simpan di storage publik.
     *
     * Kualitas diturunkan dulu; kalau masih terlalu besar, lebar gambar dikecilkan 20% dan dicoba lagi.
     */
    public static function storeDriveWebp(string $driveId, int $width, string $binary): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        $image = @imagecreatefromstring($binary);

        if (! $image instanceof \GdImage) {
            return null;
        }

        $image = self::applyOrientation($image, $binary);
        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);

        if ($sourceWidth < 1 || $sourceHeight < 1) {
            return null;
        }

        $targetWidth = min($width, $sourceWidth);

        while (true) {
            $encoded = self::encodeWebp(self::resizeImage($image, $targetWidth, $sourceWidth, $sourceHeight));

            if ($encoded !== null) {
                $path = self::driveCachePath($driveId, $width);

                return Storage::disk('public')->put($path, $encoded) ? $path : null;
            }

            if ($targetWidth <= self::MIN_WIDTH) {
                return null;
            }

            $targetWidth = max(self::MIN_WIDTH, (int) round($targetWidth * 0.8));
        }
    }

    private static function resizeImage(\GdImage $image, int $targetWidth, int $sourceWidth, int $sourceHeight): \GdImage
    {
        $targetHeight = max(1, (int) round($sourceHeight * $targetWidth / $sourceWidth));
        $resized = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagefill($resized, 0, 0, imagecolorallocatealpha($resized, 0, 0, 0, 127));
        imagealphablending($resized, true);

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $sourceWidth, $sourceHeight);

        return $resized;
    }

    private static function encodeWebp(\GdImage $image): ?string
    {
        foreach (self::WEBP_QUALITIES as $quality) {
            ob_start();
            $saved = @imagewebp($image, null, $quality);
            $binary = (string) ob_get_clean();

            if ($saved && $binary !== '' && strlen($binary) <= self::DRIVE_MAX_BYTES) {
                return $binary;
            }
        }

        return null;
    }

    /**
     * Putar gambar sesuai data EXIF Orientation (foto dari kamera/HP sering tersimpan miring).
     */
    private static function applyOrientation(\GdImage $image, string $binary): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $binary);
        rewind($stream);
        $exif = @exif_read_data($stream);
        fclose($stream);

        $angle = match (is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        return @imagerotate($image, $angle, 0) ?: $image;
    }
}
