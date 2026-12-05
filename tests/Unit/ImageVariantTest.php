<?php

namespace Tests\Unit;

use App\Support\ImageVariant;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageVariantTest extends TestCase
{
    public function test_it_stores_a_webp_drive_image_under_the_size_limit(): void
    {
        Storage::fake('public');

        $path = ImageVariant::storeDriveWebp('abc123', ImageVariant::THUMBNAIL_WIDTH, $this->jpegBinary());

        $this->assertSame('drive/abc123-w600.webp', $path);
        $this->assertTrue(Storage::disk('public')->exists($path));
        $this->assertLessThanOrEqual(ImageVariant::DRIVE_MAX_BYTES, Storage::disk('public')->size($path));

        $imageInfo = getimagesize(Storage::disk('public')->path($path));

        $this->assertNotFalse($imageInfo);
        $this->assertSame(IMAGETYPE_WEBP, $imageInfo[2]);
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
