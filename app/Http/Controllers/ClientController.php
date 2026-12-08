<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;

class ClientController extends Controller
{
    private const CLIENT_TYPES = [
        'gallery' => 'gallery',
        'photobooth' => 'photobooth',
        'lumenara' => 'lumenara',
        'livestreaming' => 'livestream',
    ];

    private const EMPTY_MESSAGES = [
        'gallery' => 'No client stories yet.',
        'photobooth' => 'Belum ada klien photobooth.',
        'lumenara' => 'Belum ada klien lumenara.',
        'livestreaming' => 'Belum ada klien livestream.',
    ];

    public function index(string $category): View
    {
        $clients = Client::query()
            ->where('client_type', self::CLIENT_TYPES[$category])
            ->latest()
            ->paginate(4);

        return view('main.'.$category, [
            'clients' => $clients,
            'detailRoute' => $category.'.detail',
            'emptyMessage' => self::EMPTY_MESSAGES[$category],
        ]);
    }

    public function show(Client $client, string $category): View
    {
        if ($client->client_type !== self::CLIENT_TYPES[$category]) {
            abort(404);
        }

        $client->load(['videos', 'photos']);

        return view('clients.detail', [
            'client' => $client,
            'listingRoute' => $category,
        ]);
    }
}
