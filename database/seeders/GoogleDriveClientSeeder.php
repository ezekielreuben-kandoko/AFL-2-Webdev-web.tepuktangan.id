<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Services\GoogleDriveService;
use Illuminate\Database\Seeder;

class GoogleDriveClientSeeder extends Seeder
{
    /**
     * @var array<int, array{name: string, type: string, month_date: string|null, sources: list<array{url: string, id: string, type: string}>}>
     */
    private const CLIENTS = [
        [
            'name' => 'Aset Galerie',
            'type' => 'gallery',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/drive/folders/1TXdXLy6SCbYxToJzOVqawrciSti5NNJU?usp=sharing', 'id' => '1TXdXLy6SCbYxToJzOVqawrciSti5NNJU', 'type' => 'folder'],
            ],
        ],
        [
            'name' => 'Stephen & Poppy Wedding',
            'type' => 'gallery',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/drive/folders/1OIFAXLVo4k2WFUKM-sA5UMDOH6YcSY_8?usp=drive_link', 'id' => '1OIFAXLVo4k2WFUKM-sA5UMDOH6YcSY_8', 'type' => 'folder'],
            ],
        ],
        [
            'name' => 'Erica & Alvin',
            'type' => 'gallery',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/drive/folders/1wOy3X01FI-ARh_u9Rui42lHpHoCbDT0K?usp=drive_link', 'id' => '1wOy3X01FI-ARh_u9Rui42lHpHoCbDT0K', 'type' => 'folder'],
            ],
        ],
        [
            'name' => 'Anthony & Meilita Wedding',
            'type' => 'gallery',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/drive/folders/18MFW5fldva2TZWqtEfkS1gT2ug8xWYnd?usp=drive_link', 'id' => '18MFW5fldva2TZWqtEfkS1gT2ug8xWYnd', 'type' => 'folder'],
                ['url' => 'https://drive.google.com/drive/folders/1ArikwrTKztkP38ezl89dn9D8zinDOs_q?usp=drive_link', 'id' => '1ArikwrTKztkP38ezl89dn9D8zinDOs_q', 'type' => 'folder'],
                ['url' => 'https://drive.google.com/drive/folders/1r7y5q0g2u6b2zgIbydlDtTxB3r58AK6R?usp=drive_link', 'id' => '1r7y5q0g2u6b2zgIbydlDtTxB3r58AK6R', 'type' => 'folder'],
            ],
        ],
        [
            'name' => 'Andy & Lydia Wedding',
            'type' => 'gallery',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/drive/folders/1HX0BndrCEFJbkUJBf8D6Fd4rKzsd6E60?usp=drive_link', 'id' => '1HX0BndrCEFJbkUJBf8D6Fd4rKzsd6E60', 'type' => 'folder'],
                ['url' => 'https://drive.google.com/drive/folders/1yAi-7Y2wYHuuWrfZ8O0qNlXbVbomEWc4?usp=share_link', 'id' => '1yAi-7Y2wYHuuWrfZ8O0qNlXbVbomEWc4', 'type' => 'folder'],
            ],
        ],
        [
            'name' => 'Yess Gallery Semua',
            'type' => 'gallery',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/file/d/13z9c12AEDBRokGI5O4GfmWxqyTUQ68du/view?usp=drive_link', 'id' => '13z9c12AEDBRokGI5O4GfmWxqyTUQ68du', 'type' => 'file'],
                ['url' => 'https://drive.google.com/file/d/1Wd7qmVl242E9QCdR_T3CQE-sh-h-vZIk/view?usp=drive_link', 'id' => '1Wd7qmVl242E9QCdR_T3CQE-sh-h-vZIk', 'type' => 'file'],
                ['url' => 'https://drive.google.com/file/d/1nUXGVG0BBYVvpalzlfturGiknA4caTZB/view?usp=drive_link', 'id' => '1nUXGVG0BBYVvpalzlfturGiknA4caTZB', 'type' => 'file'],
                ['url' => 'https://drive.google.com/file/d/1cdwONsaJ00tK45PrkuJjYhGHzCiDE7qH/view?usp=drive_link', 'id' => '1cdwONsaJ00tK45PrkuJjYhGHzCiDE7qH', 'type' => 'file'],
                ['url' => 'https://drive.google.com/file/d/1RIyFHo87xcfWJlr_l6d8Bp1-62V8AYx8/view?usp=drive_link', 'id' => '1RIyFHo87xcfWJlr_l6d8Bp1-62V8AYx8', 'type' => 'file'],
            ],
        ],
        [
            'name' => 'BTS Live Cam 1',
            'type' => 'livestream',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/file/d/1NaHtNYVpRso5ApcCQyV-zn0gwjBZKOt5/view?usp=drive_link', 'id' => '1NaHtNYVpRso5ApcCQyV-zn0gwjBZKOt5', 'type' => 'file'],
            ],
        ],
        [
            'name' => 'BTS Live Cam 2',
            'type' => 'livestream',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/file/d/1L64Rq2padJAQMvbppKNmqqrzkfCbOWxA/view?usp=drive_link', 'id' => '1L64Rq2padJAQMvbppKNmqqrzkfCbOWxA', 'type' => 'file'],
            ],
        ],
        [
            'name' => 'BTS Live Cam 3',
            'type' => 'livestream',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/file/d/1WH0K4cF3ehHejrJzEQpC59DKvSi8GLv0/view?usp=drive_link', 'id' => '1WH0K4cF3ehHejrJzEQpC59DKvSi8GLv0', 'type' => 'file'],
            ],
        ],
        [
            'name' => 'BTS Live Cam 4',
            'type' => 'livestream',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/file/d/1rxAj-KA0pYG70xxA12gb4gZTceXVJ38v/view?usp=drive_link', 'id' => '1rxAj-KA0pYG70xxA12gb4gZTceXVJ38v', 'type' => 'file'],
            ],
        ],
        [
            'name' => 'Photobooth',
            'type' => 'photobooth',
            'month_date' => null,
            'sources' => [
                ['url' => 'https://drive.google.com/drive/folders/1TXdXLy6SCbYxToJzOVqawrciSti5NNJU?usp=sharing', 'id' => '1TXdXLy6SCbYxToJzOVqawrciSti5NNJU', 'type' => 'folder'],
            ],
        ],
    ];

    public function run(): void
    {
        $drive = app(GoogleDriveService::class);

        foreach (self::CLIENTS as $data) {
            $client = Client::query()->updateOrCreate(
                ['client_name' => $data['name']],
                [
                    'client_type' => $data['type'],
                    'month_date' => $data['month_date'],
                ]
            );

            foreach ($data['sources'] as $sortOrder => $source) {
                $client->driveSources()->updateOrCreate(
                    ['drive_id' => $source['id']],
                    [
                        'url' => $source['url'],
                        'link_type' => $source['type'],
                        'sort_order' => $sortOrder,
                    ]
                );
            }

            try {
                $count = $drive->syncToClient($client);
                $this->command?->info("Synced {$count} aset untuk {$data['name']}.");
            } catch (\Throwable $e) {
                $this->command?->warn("Gagal sync {$data['name']}: ".$e->getMessage());
            }
        }
    }
}