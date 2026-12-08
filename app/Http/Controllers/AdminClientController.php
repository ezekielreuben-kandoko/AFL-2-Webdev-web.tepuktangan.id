<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientAsset;
use App\Services\GoogleDriveService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class AdminClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $query = Client::query();

        if ($search) {
            $query->where('client_name', 'like', '%'.$search.'%');
        }

        $clients = $query->latest()->paginate(4)->withQueryString();

        return view('admin.clients.index', [
            'clients' => $clients,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.create');
    }

    public function store(Request $request, GoogleDriveService $drive): RedirectResponse
    {
        $request->validate($this->rules());
        $links = $this->parseLinks($request->input('drive_links'), $drive);

        $client = new Client;
        $this->fillClient($client, $request);
        $client->save();

        $client->replaceDriveSources($links);

        $message = 'Klien berhasil ditambahkan.';

        if (count($links) > 0) {
            $message = $this->syncAndDescribe($message, $client, $drive);
        }

        return redirect()->route('admin.clients.index')->with('success', $message);
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.edit', ['client' => $client]);
    }

    public function update(Request $request, Client $client, GoogleDriveService $drive): RedirectResponse
    {
        $request->validate($this->rules());
        $links = $this->parseLinks($request->input('drive_links'), $drive);

        $this->fillClient($client, $request);
        $client->save();

        $client->replaceDriveSources($links);

        $message = 'Klien berhasil diperbarui.';

        if (count($links) > 0) {
            $message = $this->syncAndDescribe($message, $client, $drive);
        }

        return redirect()->route('admin.clients.index')->with('success', $message);
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->deleteCover($client);

        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Klien berhasil dihapus.');
    }

    public function assets(Client $client): View
    {
        return view('admin.clients.assets', ['client' => $client]);
    }

    public function syncAssets(Client $client, GoogleDriveService $drive): RedirectResponse
    {
        try {
            $count = $drive->syncToClient($client);

            return redirect()->route('admin.clients.assets', $client)
                ->with('success', $count.' aset disinkronkan dari Google Drive.');
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.clients.assets', $client)
                ->with('error', 'Gagal sync Google Drive: '.$e->getMessage());
        }
    }

    public function destroyAsset(ClientAsset $clientAsset): RedirectResponse
    {
        $clientAsset->delete();

        return redirect()->route('admin.clients.assets', $clientAsset->client_id)
            ->with('success', 'Aset dihapus dari website. File di Google Drive tidak dihapus.');
    }

    private function rules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:255'],
            'client_type' => ['required', 'string', 'max:50'],
            'month_date' => ['nullable', 'string', 'max:255'],
            'drive_links' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:8192'],
        ];
    }

    private function fillClient(Client $client, Request $request): void
    {
        $client->client_name = $request->input('client_name');
        $client->client_type = $request->input('client_type');
        $client->month_date = $request->input('month_date');

        if ($request->hasFile('cover_image')) {
            $this->deleteCover($client);
            $client->cover_image = $request->file('cover_image')->store('covers', 'public');
            $client->cover_drive_file_id = null;
        }
    }

    private function deleteCover(Client $client): void
    {
        if ($client->cover_image) {
            Storage::disk('public')->delete($client->cover_image);
        }
    }

    private function parseLinks(?string $text, GoogleDriveService $drive): array
    {
        $urls = [];

        foreach (explode("\n", (string) $text) as $line) {
            $url = trim($line);

            if ($url === '') {
                continue;
            }

            if ($drive->parseLink($url)['id'] === null) {
                throw ValidationException::withMessages([
                    'drive_links' => 'Link Google Drive tidak valid: '.$url,
                ]);
            }

            $urls[] = $url;
        }

        return $urls;
    }

    private function syncAndDescribe(string $message, Client $client, GoogleDriveService $drive): string
    {
        try {
            $count = $drive->syncToClient($client);

            return $message.' '.$count.' aset disinkronkan dari Google Drive.';
        } catch (Throwable $e) {
            report($e);

            session()->flash('warning', 'Sync Google Drive gagal: '.$e->getMessage());

            return $message;
        }
    }
}
