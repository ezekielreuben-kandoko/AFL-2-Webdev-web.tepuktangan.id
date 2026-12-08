<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientDetailLazyLoadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_detail_lazy_loads_photos_from_google(): void
    {
        $client = Client::factory()->create(['client_type' => 'gallery']);

        ClientAsset::factory()->create([
            'client_id' => $client->id,
            'drive_file_id' => 'photo-a',
            'file_type' => 'photo',
            'sort_order' => 1,
        ]);

        $this->get(route('gallery.detail', $client))
            ->assertOk()
            ->assertSee('src="https://lh3.googleusercontent.com/d/photo-a=w1200-rw"', false)
            ->assertSee('loading="lazy"', false)
            ->assertDontSee('photo-lightbox', false);
    }
}
