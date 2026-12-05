<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminClientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $clients = Client::query()
            ->when($search, fn ($q) => $q->where('client_name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(4)
            ->withQueryString();

        return view('admin.clients.index', compact('clients', 'search'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request, GoogleDriveService $drive)
    {
        $validated = $request->validate($this->clientValidationRules());

        $links = $this->parseLinks($validated['drive_links'] ?? '', $drive);

        $client = Client::create($this->clientAttributes($validated) + [
            'cover_image' => $this->uploadCoverImage($validated['cover_image'] ?? null),
        ]);

        $message = 'Klien berhasil ditambahkan.';

        if ($this->saveDriveSources($client, $links)) {
            $message = $this->appendSyncMessage($message, $client, $drive);
        }

        return redirect()->route('admin.clients.index')
            ->with('success', $message);
    }

    public function edit(Client $client)
    {
        $client->load('driveSources');

        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client, GoogleDriveService $drive)
    {
        $validated = $request->validate($this->clientValidationRules());

        $links = $this->parseLinks($validated['drive_links'] ?? '', $drive);

        $previousLinks = $this->driveLinksSignature($client);

        $client->update($this->clientAttributes($validated));

        if (($validated['cover_image'] ?? null) instanceof UploadedFile) {
            $this->replaceCover($client, $validated['cover_image']);
        }

        $hasSources = $this->saveDriveSources($client, $links);
        $sourcesChanged = $previousLinks !== $this->driveLinksSignature($client);

        $message = 'Klien berhasil diperbarui.';

        if ($hasSources && ($sourcesChanged || ! $client->drive_synced_at)) {
            $message = $this->appendSyncMessage($message, $client, $drive);
        }

        return redirect()->route('admin.clients.index')
            ->with('success', $message);
    }

    public function destroy(Client $client)
    {
        $this->deleteCover($client);

        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Klien berhasil dihapus.');
    }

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

    /**
     * @param  \Illuminate\Http\UploadedFile|null  $file
     */
    private function uploadCoverImage(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('covers', 'public');
    }

    private function replaceCover(Client $client, UploadedFile $file): void
    {
        $this->deleteCover($client);

        $client->update([
            'cover_image' => $this->uploadCoverImage($file),
            'cover_drive_file_id' => null,
        ]);
    }

    private function deleteCover(Client $client): void
    {
        if ($client->cover_image) {
            Storage::disk('public')->delete($client->cover_image);
        }
    }

    /**
     * @return array<int, array{url: string, id: string, type: string}>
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
        return $client->driveSources()->orderBy('sort_order')->pluck('url')->implode("\n");
    }

    /**
     * Replace the client's Drive sources with the parsed links.
     *
     * @param  array<int, array{url: string, id: string, type: string}>  $links
     */
    private function saveDriveSources(Client $client, array $links): bool
    {
        $existing = $client->driveSources()->get()->keyBy('drive_id');
        $keptIds = [];

        foreach ($links as $index => $link) {
            $source = $existing->get($link['id']);

            if ($source) {
                $source->update([
                    'url' => $link['url'],
                    'link_type' => $link['type'],
                    'sort_order' => $index,
                ]);
            } else {
                $source = $client->driveSources()->create([
                    'url' => $link['url'],
                    'drive_id' => $link['id'],
                    'link_type' => $link['type'],
                    'sort_order' => $index,
                ]);
            }

            $keptIds[] = $source->id;
        }

        $removedIds = $client->driveSources()
            ->whereNotIn('id', $keptIds ?: [0])
            ->pluck('id');

        if ($removedIds->isNotEmpty()) {
            $client->assets()->whereIn('client_drive_source_id', $removedIds)->delete();
            $client->driveSources()->whereIn('id', $removedIds)->delete();
        }

        return $keptIds !== [];
    }

    private function appendSyncMessage(string $message, Client $client, GoogleDriveService $drive): string
    {
        $syncMessage = $this->syncDrive($client, $drive);

        return $syncMessage ? $message.' '.$syncMessage : $message;
    }

    private function syncDrive(Client $client, GoogleDriveService $drive): ?string
    {
        try {
            $count = $drive->syncToClient($client);

            return $count.' aset disinkronkan dari Google Drive.';
        } catch (\Throwable $e) {
            report($e);

            session()->flash('warning', 'Sync Google Drive gagal: '.$e->getMessage());

            return null;
        }
    }
}
