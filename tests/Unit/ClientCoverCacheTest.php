<?php

namespace Tests\Unit;

use App\Models\Client;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientCoverCacheTest extends TestCase
{
    public function test_it_serves_the_locally_cached_webp_cover_when_available(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('drive/cover123-w800.webp', 'image');

        $client = new Client(['cover_drive_file_id' => 'cover123']);

        $this->assertStringContainsString('storage/drive/cover123-w800.webp', $client->cover_url);
    }
}
