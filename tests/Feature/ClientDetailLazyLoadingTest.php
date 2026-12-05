<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientDetailLazyLoadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_detail_defers_offscreen_photos_and_marks_them_for_reveal(): void
    {
        $client = Client::factory()->create(['client_type' => 'gallery']);

        ClientAsset::factory()->create([
            'client_id' => $client->id,
            'source' => 'gdrive',
            'drive_file_id' => 'photo-feature',
            'mime_type' => 'image/jpeg',
            'file_type' => 'photo',
            'sort_order' => 1,
        ]);

        ClientAsset::factory()->create([
            'client_id' => $client->id,
            'source' => 'gdrive',
            'drive_file_id' => 'photo-second',
            'mime_type' => 'image/jpeg',
            'file_type' => 'photo',
            'sort_order' => 2,
        ]);

        $this->get(route('gallery.detail', $client))
            ->assertOk()
            ->assertSee('class="client-detail__photo-button client-detail__photo-button--feature"', false)
            ->assertSee('class="client-detail__photo client-detail__photo--feature"', false)
            ->assertSee('class="client-detail__photo js-lazy-image"', false)
            ->assertSee('src="https://lh3.googleusercontent.com/d/photo-feature=w800"', false)
            ->assertSee('data-preview-src="https://lh3.googleusercontent.com/d/photo-feature=w2000"', false)
            ->assertSee('data-download-url="https://drive.usercontent.google.com/download?id=photo-feature&amp;export=download"', false)
            ->assertSee('class="photo-lightbox"', false)
            ->assertSee('loading="eager"', false)
            ->assertSee('loading="lazy"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('fetchpriority="low"', false)
            ->assertSee('data-src="https://lh3.googleusercontent.com/d/photo-second=w600"', false);
    }
}
