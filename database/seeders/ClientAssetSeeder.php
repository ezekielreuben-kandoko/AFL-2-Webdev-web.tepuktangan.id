<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Services\GoogleDriveService;
use Illuminate\Database\Seeder;
use Throwable;

class ClientAssetSeeder extends Seeder
{
    public function run(GoogleDriveService $drive): void
    {
        foreach (Client::all() as $client) {
            try {
                $count = $drive->syncToClient($client);
                $this->command->info("Synced {$count} aset untuk {$client->client_name}.");
            } catch (Throwable $e) {
                $this->command->warn("Gagal sync {$client->client_name}: ".$e->getMessage());
            }
        }
    }
}
