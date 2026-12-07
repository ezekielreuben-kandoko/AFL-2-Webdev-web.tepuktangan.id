<?php

namespace App\Jobs;

use App\Support\ImageVariant;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Unduh satu gambar dari Google Drive, kompres jadi WebP (~100KB), lalu simpan di storage lokal.
 *
 * Berjalan di queue supaya tidak pernah membuat halaman menunggu. Selama belum selesai,
 * halaman memakai gambar langsung dari Google.
 */
class CompressDriveImage implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(public string $driveId, public int $width) {}

    public function uniqueId(): string
    {
        return $this->driveId.'-'.$this->width;
    }

    public function handle(): void
    {
        if (Storage::disk('public')->exists(ImageVariant::driveCachePath($this->driveId, $this->width))) {
            return;
        }

        $response = Http::connectTimeout(10)
            ->timeout(30)
            ->get(ImageVariant::googleDriveUrl($this->driveId, $this->width))
            ->throw();

        if (str_starts_with((string) $response->header('Content-Type'), 'image/')) {
            ImageVariant::storeDriveWebp($this->driveId, $this->width, $response->body());
        }
    }
}
