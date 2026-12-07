<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Services\GoogleDriveService;
use Illuminate\Database\Seeder;

class ClientAssetSeeder extends Seeder
{
    /**
     * Isi tabel client_assets dengan foto/video dari link Google Drive setiap klien.
     */
    public function run(GoogleDriveService $drive): void
    {
        Client::query()->each(function (Client $client) use ($drive): void {
            try {
                $count = $drive->syncToClient($client);
                $this->command?->info("Synced {$count} aset untuk {$client->client_name}.");
            } catch (\Throwable $e) {
                $this->command?->warn("Gagal sync {$client->client_name}: ".$e->getMessage());
            }
        });
    }
}
