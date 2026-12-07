<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientDetailLazyLoadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_detail_lazy_loads_photos_and_prefers_the_cached_webp(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('drive/photo-cached-w1200.webp', 'image');

        $client = Client::factory()->create(['client_type' => 'gallery']);

        ClientAsset::factory()->create([
            'client_id' => $client->id,
            'drive_file_id' => 'photo-cached',
            'file_type' => 'photo',
            'sort_order' => 1,
        ]);

        ClientAsset::factory()->create([
            'client_id' => $client->id,
            'drive_file_id' => 'photo-uncached',
            'file_type' => 'photo',
            'sort_order' => 2,
        ]);

        $this->get(route('gallery.detail', $client))
            ->assertOk()
            ->assertSee('storage/drive/photo-cached-w1200.webp', false)
            ->assertSee('src="https://lh3.googleusercontent.com/d/photo-uncached=w1200"', false)
            ->assertSee('loading="lazy"', false)
            ->assertDontSee('photo-lightbox', false);
    }
}
