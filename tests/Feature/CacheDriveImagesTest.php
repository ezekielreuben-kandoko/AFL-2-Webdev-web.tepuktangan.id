<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CacheDriveImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_caches_drive_photos_as_webp_and_removes_the_legacy_jpg(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('drive/photo-w600.jpg', 'old image');

        Http::fake([
            'lh3.googleusercontent.com/*' => Http::response($this->jpegBinary(), 200, [
                'Content-Type' => 'image/jpeg',
            ]),
        ]);

        $client = Client::factory()->create(['client_type' => 'gallery']);

        ClientAsset::factory()->create([
            'client_id' => $client->id,
            'drive_file_id' => 'photo',
            'file_type' => 'photo',
            'sort_order' => 1,
        ]);

        $this->artisan('drive:cache-images')->assertSuccessful();

        $this->assertTrue(Storage::disk('public')->exists('drive/photo-w600.webp'));
        $this->assertTrue(Storage::disk('public')->exists('drive/photo-w800.webp'));
        $this->assertTrue(Storage::disk('public')->exists('drive/photo-w1200.webp'));
        $this->assertFalse(Storage::disk('public')->exists('drive/photo-w600.jpg'));
    }

    private function jpegBinary(): string
    {
        $image = imagecreatetruecolor(900, 600);

        for ($x = 0; $x < 900; $x += 30) {
            $color = imagecolorallocate($image, $x % 256, ($x * 3) % 256, ($x * 7) % 256);
            imagefilledrectangle($image, $x, 0, $x + 29, 599, $color);
        }

        ob_start();
        imagejpeg($image, null, 90);

        return (string) ob_get_clean();
    }
}
