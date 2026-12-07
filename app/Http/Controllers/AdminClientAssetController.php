<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientAsset;
use App\Services\GoogleDriveService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminClientAssetController extends Controller
{
    public function index(Client $client): View
    {
        return view('admin.clients.assets', compact('client'));
    }

    public function sync(Client $client, GoogleDriveService $drive): RedirectResponse
    {
        $redirect = redirect()->route('admin.clients.assets', $client);

        try {
            return $redirect->with('success', $drive->syncToClient($client).' aset disinkronkan dari Google Drive.');
        } catch (\Throwable $e) {
            report($e);

            return $redirect->with('error', 'Gagal sync Google Drive: '.$e->getMessage());
        }
    }

    public function destroy(ClientAsset $clientAsset): RedirectResponse
    {
        $clientAsset->delete();

        return redirect()->route('admin.clients.assets', $clientAsset->client_id)
            ->with('success', 'Aset dihapus dari website. File di Google Drive tidak dihapus.');
    }
}
