<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * @var array<string, array{view: string, detail_route: string, listing_route: string, empty: string}>
     */
    private const TYPES = [
        'gallery' => [
            'view' => 'main.gallery',
            'detail_route' => 'gallery.detail',
            'listing_route' => 'gallery',
            'empty' => 'No client stories yet.',
        ],
        'photobooth' => [
            'view' => 'main.photobooth',
            'detail_route' => 'photobooth.detail',
            'listing_route' => 'photobooth',
            'empty' => 'Belum ada klien photobooth.',
        ],
        'lumenara' => [
            'view' => 'main.lumenara',
            'detail_route' => 'lumenara.detail',
            'listing_route' => 'lumenara',
            'empty' => 'Belum ada klien lumenara.',
        ],
        'livestream' => [
            'view' => 'main.livestreaming',
            'detail_route' => 'livestreaming.detail',
            'listing_route' => 'livestreaming',
            'empty' => 'Belum ada klien livestream.',
        ],
    ];

    public function galleryClients(Request $request): View
    {
        return $this->listClients($request, 'gallery');
    }

    public function photoboothClients(Request $request): View
    {
        return $this->listClients($request, 'photobooth');
    }

    public function lumenaraClients(Request $request): View
    {
        return $this->listClients($request, 'lumenara');
    }

    public function livestreamingClients(Request $request): View
    {
        return $this->listClients($request, 'livestream');
    }

    public function galleryDetail(Client $client): View
    {
        return $this->showClient('gallery', $client);
    }

    public function photoboothDetail(Client $client): View
    {
        return $this->showClient('photobooth', $client);
    }

    public function lumenaraDetail(Client $client): View
    {
        return $this->showClient('lumenara', $client);
    }

    public function livestreamDetail(Client $client): View
    {
        return $this->showClient('livestream', $client);
    }

    private function listClients(Request $request, string $type): View
    {
        $config = self::TYPES[$type];

        $clients = Client::query()
            ->where('client_type', $type)
            ->latest()
            ->paginate(4)
            ->withQueryString();

        return view($config['view'], [
            'clients' => $clients,
            'detailRoute' => $config['detail_route'],
            'emptyMessage' => $config['empty'],
        ]);
    }

    private function showClient(string $type, Client $client): View
    {
        abort_unless($client->client_type === $type, 404);

        $client->load(['videos', 'photos']);

        return view('clients.detail', [
            'client' => $client,
            'listingRoute' => self::TYPES[$type]['listing_route'],
        ]);
    }
}
