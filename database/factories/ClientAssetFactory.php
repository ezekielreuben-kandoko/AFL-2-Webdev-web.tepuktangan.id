<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\ClientAsset;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientAsset>
 */
class ClientAssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'source' => 'gdrive',
            'drive_file_id' => fake()->sha1(),
            'mime_type' => 'image/jpeg',
            'file_type' => 'photo',
            'alt' => null,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
