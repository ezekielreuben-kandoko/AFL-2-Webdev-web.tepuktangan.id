<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;

class ClientController extends Controller
{
    /**
     * Halaman kategori klien. Key = nama route (dan view main.{key}), type = nilai kolom client_type.
     *
     * @var array<string, array{type: string, empty: string}>
     */
    public const CATEGORIES = [
        'gallery' => ['type' => 'gallery', 'empty' => 'No client stories yet.'],
        'photobooth' => ['type' => 'photobooth', 'empty' => 'Belum ada klien photobooth.'],
        'lumenara' => ['type' => 'lumenara', 'empty' => 'Belum ada klien lumenara.'],
        'livestreaming' => ['type' => 'livestream', 'empty' => 'Belum ada klien livestream.'],
    ];

    public function index(string $category): View
    {
        $clients = Client::query()
            ->where('client_type', self::CATEGORIES[$category]['type'])
            ->latest()
            ->paginate(4)
            ->withQueryString();

        return view("main.{$category}", [
            'clients' => $clients,
            'detailRoute' => "{$category}.detail",
            'emptyMessage' => self::CATEGORIES[$category]['empty'],
        ]);
    }

    public function show(Client $client, string $category): View
    {
        abort_unless($client->client_type === self::CATEGORIES[$category]['type'], 404);

        $client->load(['videos', 'photos']);

        return view('clients.detail', [
            'client' => $client,
            'listingRoute' => $category,
        ]);
    }
}
