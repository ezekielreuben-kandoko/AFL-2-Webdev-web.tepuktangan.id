<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientAssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'drive_file_id' => fake()->sha1(),
            'file_type' => 'photo',
            'alt' => null,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
