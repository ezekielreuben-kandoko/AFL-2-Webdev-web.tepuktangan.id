<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageVariant
{
    public const THUMBNAIL_WIDTH = 600;

    public const FEATURE_WIDTH = 1200;

    public const COVER_WIDTH = 800;

    public const COLLAGE_WIDTH = 800;

    public const PREVIEW_WIDTH = 2000;

    public const DRIVE_MAX_BYTES = 100000;

    private const QUALITY = 78;

    private const DRIVE_WEBP_QUALITIES = [75, 70, 65, 60, 55, 50, 45, 40];

    public static function path(string $sourcePath, int $width): string
    {
        return sprintf('thumbnails/%d/%s.webp', $width, sha1($sourcePath));
    }

    public static function publicUrl(string $path): ?string
    {
        return Storage::disk('public')->exists($path) ? asset('storage/'.$path) : null;
    }

    public static function googleDriveUrl(string $driveId, int $width): string
    {
        return 'https://lh3.googleusercontent.com/d/'.$driveId.'=w'.$width;
    }

    public static function driveUrl(string $driveId, int $width): string
    {
        return self::publicUrl(self::driveCachePath($driveId, $width))
            ?? self::publicUrl(self::legacyDriveCachePath($driveId, $width))
            ?? self::googleDriveUrl($driveId, $width);
    }

    public static function driveCachePath(string $driveId, int $width): string
    {
        return 'drive/'.$driveId.'-w'.$width.'.webp';
    }

    public static function legacyDriveCachePath(string $driveId, int $width): string
    {
        return 'drive/'.$driveId.'-w'.$width.'.jpg';
    }

    public static function googleDrivePreviewUrl(string $driveId): string
    {
        return self::googleDriveUrl($driveId, self::PREVIEW_WIDTH);
    }

    public static function googleDriveDownloadUrl(string $driveId): string
    {
        return 'https://drive.usercontent.google.com/download?id='.rawurlencode($driveId).'&export=download';
    }

    public static function storeDriveWebp(string $driveId, int $width, string $binary, ?int $maxBytes = self::DRIVE_MAX_BYTES): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        $image = @imagecreatefromstring($binary);

        if (! $image instanceof \GdImage) {
            return null;
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'drive_');

        if ($tempFile !== false) {
            file_put_contents($tempFile, $binary);
            $image = self::applyOrientation($image, $tempFile);
            @unlink($tempFile);
        }

        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);

        if ($sourceWidth < 1 || $sourceHeight < 1) {
            return null;
        }

        $targetWidth = min($width, $sourceWidth);

        while (true) {
            $resized = self::resizeImage($image, $targetWidth, $sourceWidth, $sourceHeight);
            $encoded = self::encodeWebp($resized, $maxBytes);

            if ($encoded !== null) {
                $path = self::driveCachePath($driveId, $width);
                $disk = Storage::disk('public');
                $disk->makeDirectory(dirname($path));

                return $disk->put($path, $encoded) ? $path : null;
            }

            if ($maxBytes === null || $targetWidth <= 320) {
                return null;
            }

            $targetWidth = max(320, (int) round($targetWidth * 0.8));
        }
    }

    private static function resizeImage(\GdImage $image, int $targetWidth, int $sourceWidth, int $sourceHeight): \GdImage
    {
        $targetHeight = max(1, (int) round($sourceHeight * $targetWidth / $sourceWidth));
        $resized = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefill($resized, 0, 0, $transparent);
        imagealphablending($resized, true);

        imagecopyresampled(
            $resized,
            $image,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $sourceWidth,
            $sourceHeight
        );

        return $resized;
    }

    private static function encodeWebp(\GdImage $image, ?int $maxBytes): ?string
    {
        foreach (self::DRIVE_WEBP_QUALITIES as $quality) {
            ob_start();
            $saved = @imagewebp($image, null, $quality);
            $binary = (string) ob_get_clean();

            if ($saved && $binary !== '' && ($maxBytes === null || strlen($binary) <= $maxBytes)) {
                return $binary;
            }
        }

        return null;
    }

    public static function generate(string $sourcePath, int $width, bool $force = false): ?string
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($sourcePath) || ! function_exists('imagewebp')) {
            return null;
        }

        $sourceFile = $disk->path($sourcePath);
        $targetPath = self::path($sourcePath, $width);
        $targetFile = $disk->path($targetPath);

        if (! $force && is_file($targetFile) && filemtime($targetFile) >= filemtime($sourceFile)) {
            return $targetPath;
        }

        $image = self::createImage($sourceFile);

        if ($image === null) {
            return null;
        }

        $image = self::applyOrientation($image, $sourceFile);
        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);

        if ($sourceWidth < 1 || $sourceHeight < 1) {
            return null;
        }

        $targetWidth = min($width, $sourceWidth);
        $targetHeight = max(1, (int) round($sourceHeight * $targetWidth / $sourceWidth));

        $resized = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefill($resized, 0, 0, $transparent);
        imagealphablending($resized, true);

        imagecopyresampled(
            $resized,
            $image,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $sourceWidth,
            $sourceHeight
        );

        $disk->makeDirectory(dirname($targetPath));

        $saved = imagewebp($resized, $targetFile, self::QUALITY);

        if (! $saved) {
            @unlink($targetFile);

            return null;
        }

        return $targetPath;
    }

    /**
     * @param  array<int, string>  $extensions
     */
    public static function createImage(string $file, array $extensions = ['jpg', 'jpeg', 'png', 'webp']): ?\GdImage
    {
        if (! is_file($file)) {
            return null;
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (! in_array($extension, $extensions, true)) {
            return null;
        }

        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($file),
            'png' => @imagecreatefrompng($file),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : null,
            default => null,
        };

        return $image instanceof \GdImage ? $image : null;
    }

    private static function applyOrientation(\GdImage $image, string $file): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($file);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = @imagerotate($image, $angle, 0);

        if ($rotated === false) {
            return $image;
        }

        return $rotated;
    }
}
