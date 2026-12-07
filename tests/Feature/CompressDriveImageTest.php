<?php

namespace Tests\Feature;

use App\Jobs\CompressDriveImage;
use App\Models\Client;
use App\Services\GoogleDriveService;
use App\Support\ImageVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompressDriveImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_compresses_a_drive_photo_to_webp_under_the_size_limit(): void
    {
        Storage::fake('public');
        Http::fake([
            'lh3.googleusercontent.com/*' => Http::response($this->noisyJpegBinary(), 200, ['Content-Type' => 'image/jpeg']),
        ]);

        (new CompressDriveImage('photo-a', ImageVariant::FEATURE_WIDTH))->handle();

        $path = 'drive/photo-a-w1200.webp';
        $this->assertTrue(Storage::disk('public')->exists($path));
        $this->assertLessThanOrEqual(ImageVariant::DRIVE_MAX_BYTES, Storage::disk('public')->size($path));
    }

    public function test_it_skips_images_that_are_already_compressed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('drive/photo-a-w1200.webp', 'image');
        Http::fake();

        (new CompressDriveImage('photo-a', ImageVariant::FEATURE_WIDTH))->handle();

        Http::assertNothingSent();
    }

    public function test_syncing_from_drive_queues_compression_only_for_images_without_a_local_webp(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('drive/photo-done-w1200.webp', 'image');
        Queue::fake();
        config(['services.google.drive_api_key' => 'test-key']);

        Http::fake([
            'www.googleapis.com/*' => Http::response(['files' => [
                ['id' => 'photo-new', 'name' => 'a.jpg', 'mimeType' => 'image/jpeg'],
                ['id' => 'photo-done', 'name' => 'b.jpg', 'mimeType' => 'image/jpeg'],
                ['id' => 'video-x', 'name' => 'c.mp4', 'mimeType' => 'video/mp4'],
            ]]),
        ]);

        $client = Client::factory()->create();
        $client->driveSources()->create([
            'url' => 'https://drive.google.com/drive/folders/folder-a',
            'drive_id' => 'folder-a',
            'link_type' => 'folder',
        ]);

        app(GoogleDriveService::class)->syncToClient($client);

        Queue::assertPushed(CompressDriveImage::class, 2);
        Queue::assertPushed(fn (CompressDriveImage $job) => $job->driveId === 'photo-new' && $job->width === ImageVariant::FEATURE_WIDTH);
        Queue::assertPushed(fn (CompressDriveImage $job) => $job->driveId === 'photo-new' && $job->width === ImageVariant::COVER_WIDTH);
    }

    /**
     * Random noise compresses poorly, so this image is well above the size limit at full quality.
     */
    private function noisyJpegBinary(): string
    {
        mt_srand(42);
        $image = imagecreatetruecolor(1600, 1067);

        for ($x = 0; $x < 1600; $x += 4) {
            for ($y = 0; $y < 1067; $y += 4) {
                $color = imagecolorallocate($image, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255));
                imagefilledrectangle($image, $x, $y, $x + 3, $y + 3, $color);
            }
        }

        ob_start();
        imagejpeg($image, null, 90);

        return (string) ob_get_clean();
    }
}
