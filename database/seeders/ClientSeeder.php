<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Services\GoogleDriveService;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Daftar klien beserta link Google Drive-nya.
     *
     * Klien yang tidak ada di daftar ini akan dihapus (beserta aset dan link Drive-nya).
     *
     * @var list<array{name: string, type: string, links: list<string>}>
     */
    private const CLIENTS = [
        // Gallery
        [
            'name' => 'Erica & Alvin',
            'type' => 'gallery',
            'links' => [
                'https://drive.google.com/drive/folders/1wOy3X01FI-ARh_u9Rui42lHpHoCbDT0K?usp=drive_link',
            ],
        ],
        [
            'name' => 'Anthony & Meilita',
            'type' => 'gallery',
            'links' => [
                'https://drive.google.com/drive/folders/1r7y5q0g2u6b2zgIbydlDtTxB3r58AK6R?usp=drive_link',
                'https://drive.google.com/drive/folders/18MFW5fldva2TZWqtEfkS1gT2ug8xWYnd?usp=drive_link',
                'https://drive.google.com/drive/folders/1ArikwrTKztkP38ezl89dn9D8zinDOs_q?usp=drive_link',
            ],
        ],
        [
            'name' => 'Andy & Lydia Wedding',
            'type' => 'gallery',
            'links' => [
                'https://drive.google.com/drive/folders/1HX0BndrCEFJbkUJBf8D6Fd4rKzsd6E60?usp=drive_link',
                'https://drive.google.com/drive/folders/1yAi-7Y2wYHuuWrfZ8O0qNlXbVbomEWc4?usp=share_link',
            ],
        ],

        // Livestream
        [
            'name' => 'BTS Elementary School',
            'type' => 'livestream',
            'links' => [
                'https://drive.google.com/file/d/1NaHtNYVpRso5ApcCQyV-zn0gwjBZKOt5/view?usp=drive_link',
            ],
        ],
        [
            'name' => 'BTS Livecam Gold Run',
            'type' => 'livestream',
            'links' => [
                'https://drive.google.com/file/d/1L64Rq2padJAQMvbppKNmqqrzkfCbOWxA/view?usp=drive_link',
            ],
        ],
        [
            'name' => 'BTS Olymprun',
            'type' => 'livestream',
            'links' => [
                'https://drive.google.com/file/d/1WH0K4cF3ehHejrJzEQpC59DKvSi8GLv0/view?usp=drive_link',
            ],
        ],
        [
            'name' => 'BTS SMP Cita Hati',
            'type' => 'livestream',
            'links' => [
                'https://drive.google.com/file/d/1rxAj-KA0pYG70xxA12gb4gZTceXVJ38v/view?usp=drive_link',
            ],
        ],

        // Photobooth
        [
            'name' => 'Jeremy & Anggraini',
            'type' => 'photobooth',
            'links' => [
                'https://drive.google.com/drive/folders/1jyaeV2yL9vDuZbowI9Utq4hAXT8layBI?usp=drive_link',
            ],
        ],
        [
            'name' => 'Hendy & Sonia',
            'type' => 'photobooth',
            'links' => [
                'https://drive.google.com/drive/folders/1LzD6q_Nbb4BeE38fjGLznO_lAfhLecEE?usp=drive_link',
            ],
        ],
        [
            'name' => 'Calvin & Meili',
            'type' => 'photobooth',
            'links' => [
                'https://drive.google.com/drive/folders/1rhYIQxf6Xhos0f-hunmKhfj50N-DlHug?usp=drive_link',
            ],
        ],
        [
            'name' => 'Luna',
            'type' => 'photobooth',
            'links' => [
                'https://drive.google.com/drive/folders/1W97pMzstr6t-XnUPwD_ICiKgZZASljet?usp=drive_link',
            ],
        ],
        [
            'name' => 'Arul & Silvia',
            'type' => 'photobooth',
            'links' => [
                'https://drive.google.com/drive/folders/1WOP-Lr-2LjqYdGReVCX35TjN_d5r0Um7?usp=drive_link',
            ],
        ],
    ];

    /**
     * Buat/perbarui klien dan link Google Drive-nya, lalu hapus klien lama yang tidak ada di daftar.
     */
    public function run(GoogleDriveService $drive): void
    {
        Client::query()
            ->whereNotIn('client_name', array_column(self::CLIENTS, 'name'))
            ->get()
            ->each(fn (Client $client) => $client->delete());

        foreach (self::CLIENTS as $data) {
            $client = Client::query()->updateOrCreate(
                ['client_name' => $data['name']],
                ['client_type' => $data['type']]
            );

            $client->replaceDriveSources(array_map(
                fn (string $url) => ['url' => $url] + $drive->parseLink($url),
                $data['links']
            ));
        }
    }
}
