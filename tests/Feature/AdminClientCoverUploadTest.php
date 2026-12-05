<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminClientCoverUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_cover_upload_is_optional_when_creating_client(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.clients.store'), [
            'client_name' => 'Tanpa Cover',
            'client_type' => 'gallery',
        ])->assertRedirect(route('admin.clients.index'));

        $client = Client::where('client_name', 'Tanpa Cover')->firstOrFail();

        $this->assertNull($client->cover_image);
        $this->assertNull($client->cover_url);
    }

    public function test_admin_can_upload_a_manual_cover(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.clients.store'), [
            'client_name' => 'Dengan Cover',
            'client_type' => 'gallery',
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
        ])->assertRedirect(route('admin.clients.index'));

        $client = Client::where('client_name', 'Dengan Cover')->firstOrFail();

        $this->assertNotNull($client->cover_image);
        Storage::disk('public')->assertExists($client->cover_image);
        $this->assertStringContainsString('storage/'.$client->cover_image, $client->cover_url);
    }

    public function test_manual_cover_takes_precedence_over_drive_cover(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('covers/manual.jpg', 'image');

        $client = Client::factory()->create([
            'client_type' => 'gallery',
            'cover_image' => 'covers/manual.jpg',
            'cover_drive_file_id' => 'drive-cover',
        ]);

        $this->assertStringContainsString('storage/covers/manual.jpg', $client->cover_url);
        $this->assertStringNotContainsString('lh3.googleusercontent.com', $client->cover_url);
    }

    public function test_replacing_cover_deletes_the_old_file(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('covers/old.jpg', 'old');

        $user = User::factory()->create();

        $client = Client::factory()->create([
            'client_type' => 'gallery',
            'cover_image' => 'covers/old.jpg',
        ]);

        $this->actingAs($user)->put(route('admin.clients.update', $client), [
            'client_name' => $client->client_name,
            'client_type' => $client->client_type,
            'cover_image' => UploadedFile::fake()->image('new.jpg', 800, 600),
        ])->assertRedirect(route('admin.clients.index'));

        $client->refresh();

        $this->assertNotSame('covers/old.jpg', $client->cover_image);
        Storage::disk('public')->assertMissing('covers/old.jpg');
        Storage::disk('public')->assertExists($client->cover_image);
    }
}
