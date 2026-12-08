<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientAsset;
use App\Services\GoogleDriveService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $clients = Client::query()
            ->when($search, fn ($query) => $query->where('client_name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(4)
            ->withQueryString();

        return view('admin.clients.index', compact('clients', 'search'));
    }

    public function create(): View
    {
        return view('admin.clients.create');
    }

    public function store(Request $request, GoogleDriveService $drive): RedirectResponse
    {
        $validated = $request->validate($this->clientValidationRules());
        $links = $this->parseLinks($validated['drive_links'] ?? '', $drive);

        $client = Client::create($this->clientAttributes($validated) + [
            'cover_image' => $this->storeCover($validated['cover_image'] ?? null),
        ]);

        $client->replaceDriveSources($links);

        $message = 'Klien berhasil ditambahkan.';

        if ($links !== []) {
            $message = $this->syncAndDescribe($message, $client, $drive);
        }

        return redirect()->route('admin.clients.index')->with('success', $message);
    }

    public function edit(Client $client): View
    {
        $client->load('driveSources');

        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client, GoogleDriveService $drive): RedirectResponse
    {
        $validated = $request->validate($this->clientValidationRules());
        $links = $this->parseLinks($validated['drive_links'] ?? '', $drive);
        $previousLinks = $this->driveLinksSignature($client);

        $attributes = $this->clientAttributes($validated);

        // Cover baru menggantikan cover lama dan cover otomatis dari Drive.
        if (($validated['cover_image'] ?? null) instanceof UploadedFile) {
            $this->deleteCover($client);
            $attributes['cover_image'] = $this->storeCover($validated['cover_image']);
            $attributes['cover_drive_file_id'] = null;
        }

        $client->update($attributes);

        $client->replaceDriveSources($links);

        $sourcesChanged = $previousLinks !== $this->driveLinksSignature($client);
        $message = 'Klien berhasil diperbarui.';

        if ($links !== [] && ($sourcesChanged || ! $client->drive_synced_at)) {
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
        return view('admin.clients.assets', compact('client'));
    }

    public function syncAssets(Client $client, GoogleDriveService $drive): RedirectResponse
    {
        $redirect = redirect()->route('admin.clients.assets', $client);

        try {
            return $redirect->with('success', $drive->syncToClient($client).' aset disinkronkan dari Google Drive.');
        } catch (\Throwable $e) {
            report($e);

            return $redirect->with('error', 'Gagal sync Google Drive: '.$e->getMessage());
        }
    }

    /**
     * Hapus aset dari website saja; file di Google Drive tidak ikut terhapus.
     */
    public function destroyAsset(ClientAsset $clientAsset): RedirectResponse
    {
        $clientAsset->delete();

        return redirect()->route('admin.clients.assets', $clientAsset->client_id)
            ->with('success', 'Aset dihapus dari website. File di Google Drive tidak dihapus.');
    }

    /**
     * @return array<string, list<string>>
     */
    private function clientValidationRules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:255'],
            'client_type' => ['required', 'string', 'max:50'],
            'month_date' => ['nullable', 'string', 'max:255'],
            'drive_links' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:8192'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{client_name: string, client_type: string, month_date: string|null}
     */
    private function clientAttributes(array $validated): array
    {
        return [
            'client_name' => $validated['client_name'],
            'client_type' => $validated['client_type'],
            'month_date' => $validated['month_date'] ?? null,
        ];
    }

    private function storeCover(?UploadedFile $file): ?string
    {
        return $file?->store('covers', 'public');
    }

    private function deleteCover(Client $client): void
    {
        if ($client->cover_image) {
            Storage::disk('public')->delete($client->cover_image);
        }
    }

    /**
     * Ubah isi textarea (satu link per baris) menjadi daftar link Drive yang valid.
     *
     * @return list<array{url: string, id: string, type: string}>
     */
    private function parseLinks(string $links, GoogleDriveService $drive): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $links))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->map(function (string $line) use ($drive) {
                $link = $drive->parseLink($line);

                if (! $link['id']) {
                    throw ValidationException::withMessages([
                        'drive_links' => 'Link Google Drive tidak valid: '.$line,
                    ]);
                }

                return ['url' => $line, 'id' => $link['id'], 'type' => $link['type']];
            })
            ->all();
    }

    private function driveLinksSignature(Client $client): string
    {
        return $client->driveSources()->pluck('url')->implode("\n");
    }

    /**
     * Sync aset dari Drive dan tambahkan hasilnya ke pesan sukses. Kalau gagal, tampilkan peringatan.
     */
    private function syncAndDescribe(string $message, Client $client, GoogleDriveService $drive): string
    {
        try {
            return $message.' '.$drive->syncToClient($client).' aset disinkronkan dari Google Drive.';
        } catch (\Throwable $e) {
            report($e);

            session()->flash('warning', 'Sync Google Drive gagal: '.$e->getMessage());

            return $message;
        }
    }
}
