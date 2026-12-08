<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\ClientAsset;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientImageUrlTest extends TestCase
{
    public function test_photos_are_served_as_webp_from_google(): void
    {
        $asset = new ClientAsset(['drive_file_id' => 'abc123', 'file_type' => 'photo']);

        $this->assertSame('https://lh3.googleusercontent.com/d/abc123=w1200-rw', $asset->url);
        $this->assertSame('https://lh3.googleusercontent.com/d/abc123=w600-rw', $asset->thumbnail_url);
    }

    public function test_the_drive_cover_is_used_when_no_cover_was_uploaded(): void
    {
        Storage::fake('public');

        $client = new Client(['cover_drive_file_id' => 'cover123']);

        $this->assertSame('https://lh3.googleusercontent.com/d/cover123=w800-rw', $client->cover_url);
    }
}
