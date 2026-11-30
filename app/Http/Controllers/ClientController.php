<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function galleryClients(Request $request): View
    {
        return $this->listClients($request, 'gallery', 'gallery', 'gallery.detail', 'No client stories yet.');
    }

    public function photoboothClients(Request $request): View
    {
        return $this->listClients(
            $request,
            'photobooth',
            'photobooth',
            'photobooth.detail',
            'Belum ada klien photobooth.'
        );
    }

    public function lumenaraClients(Request $request): View
    {
        return $this->listClients(
            $request,
            'lumenara',
            'lumenara',
            'lumenara.detail',
            'Belum ada klien lumenara.'
        );
    }

    public function livestreamingClients(Request $request): View
    {
        return $this->listClients(
            $request,
            'livestream',
            'livestreaming',
            'livestreaming.detail',
            'Belum ada klien livestream.'
        );
    }

    public function galleryDetail(Client $client): View
    {
        return $this->showClient('gallery', $client, 'gallerydetail');
    }

    public function photoboothDetail(Client $client): View
    {
        return $this->showClient('photobooth', $client, 'photoboothdetail');
    }

    public function lumenaraDetail(Client $client): View
    {
        return $this->showClient('lumenara', $client, 'lumenaradetail');
    }

    public function livestreamDetail(Client $client): View
    {
        return $this->showClient('livestream', $client, 'livestreamdetail');
    }

    private function listClients(Request $request, string $type, string $view, string $detailRoute, string $emptyMessage): View
    {
        $clients = Client::query()
            ->where('client_type', $type)
            ->latest()
            ->paginate(4)
            ->withQueryString();

        return view($view, [
            'clients' => $clients,
            'detailRoute' => $detailRoute,
            'emptyMessage' => $emptyMessage,
        ]);
    }

    private function showClient(string $type, Client $client, string $view): View
    {
        abort_unless($client->client_type === $type, 404);

        $client->load(['videos', 'photos']);

        return view($view, [
            'client' => $client,
        ]);
    }
}
