<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@tepuktangan.com'],
            ['name' => 'Administrator', 'password' => 'tepuktangan']
        );

        $this->call([
            ClientSeeder::class,
            ClientAssetSeeder::class,
        ]);
    }
}
