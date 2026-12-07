<?php

namespace App\Services;

use App\Jobs\CompressDriveImage;
use App\Models\Client;
use App\Support\ImageVariant;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GoogleDriveService
{
    private const FILES_ENDPOINT = 'https://www.googleapis.com/drive/v3/files';

    private const FOLDER_MIME = 'application/vnd.google-apps.folder';

    /**
     * Parse a Google Drive link (folder, file, or raw ID) into its ID and type.
     *
     * @return array{id: ?string, type: ?string}
     */
    public function parseLink(string $url): array
    {
        $url = trim($url);

        if ($url === '') {
            return ['id' => null, 'type' => null];
        }

        if (preg_match('#/folders/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return ['id' => $matches[1], 'type' => 'folder'];
        }

        if (preg_match('#/file/d/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return ['id' => $matches[1], 'type' => 'file'];
        }

        if (preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return ['id' => $matches[1], 'type' => 'file'];
        }

        if (preg_match('#^[a-zA-Z0-9_-]{20,}$#', $url)) {
            return ['id' => $url, 'type' => 'folder'];
        }

        return ['id' => null, 'type' => null];
    }

    /**
     * Sync every Drive source of a client into the client_assets table.
     */
    public function syncToClient(Client $client): int
    {
        $sources = $client->driveSources()->get();

        if ($sources->isEmpty()) {
            throw new RuntimeException('Belum ada link Google Drive untuk klien ini.');
        }

        $syncedIds = collect();

        foreach ($sources as $source) {
            $media = $source->link_type === 'file'
                ? array_filter([$this->getFile($source->drive_id)])
                : $this->listFolder($source->drive_id);

            $files = collect($media)
                ->unique('id')
                ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
                ->values();

            foreach ($files as $index => $file) {
                $client->assets()->updateOrCreate(
                    ['drive_file_id' => $file['id']],
                    [
                        'client_drive_source_id' => $source->id,
                        'file_type' => str_starts_with((string) ($file['mimeType'] ?? ''), 'video/') ? 'video' : 'photo',
                        'alt' => $file['name'] ?? $client->client_name,
                        'sort_order' => $index,
                    ]
                );
            }

            $client->assets()
                ->where('client_drive_source_id', $source->id)
                ->whereNotIn('drive_file_id', $files->pluck('id'))
                ->delete();

            $syncedIds->push(...$files->pluck('id'));
        }

        if (! $client->cover_drive_file_id) {
            $coverAsset = $client->assets()
                ->orderByRaw("file_type = 'photo' desc")
                ->orderBy('sort_order')
                ->first();

            $client->cover_drive_file_id = $coverAsset?->drive_file_id;
        }

        $client->drive_synced_at = now();
        $client->save();

        $this->queueCompression($client);

        return $syncedIds->unique()->count();
    }

    /**
     * Antrekan kompres WebP untuk foto dan cover yang belum punya versi lokal.
     */
    private function queueCompression(Client $client): void
    {
        $images = $client->photos()->pluck('drive_file_id')
            ->map(fn (string $driveId) => [$driveId, ImageVariant::FEATURE_WIDTH])
            ->push([$client->cover_drive_file_id, ImageVariant::COVER_WIDTH]);

        foreach ($images as [$driveId, $width]) {
            if ($driveId && ! Storage::disk('public')->exists(ImageVariant::driveCachePath($driveId, $width))) {
                CompressDriveImage::dispatch($driveId, $width);
            }
        }
    }

    /**
     * @param  array<int, string>  $visited
     * @return array<int, array<string, mixed>>
     */
    private function listFolder(string $folderId, array $visited = []): array
    {
        if (in_array($folderId, $visited, true)) {
            return [];
        }

        $visited[] = $folderId;
        $files = [];
        $pageToken = null;

        do {
            $response = $this->request([
                'q' => "'{$folderId}' in parents and trashed = false",
                'fields' => 'nextPageToken, files(id, name, mimeType)',
                'pageSize' => 1000,
                'pageToken' => $pageToken,
                'supportsAllDrives' => 'true',
                'includeItemsFromAllDrives' => 'true',
            ]);

            $payload = $response->json();

            foreach ($payload['files'] ?? [] as $file) {
                $mimeType = (string) ($file['mimeType'] ?? '');

                if ($mimeType === self::FOLDER_MIME) {
                    $files = array_merge($files, $this->listFolder($file['id'], $visited));

                    continue;
                }

                if ($this->isMedia($mimeType)) {
                    $files[] = $file;
                }
            }

            $pageToken = $payload['nextPageToken'] ?? null;
        } while ($pageToken);

        return $files;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getFile(string $fileId): ?array
    {
        $response = $this->request(
            ['fields' => 'id, name, mimeType', 'supportsAllDrives' => 'true'],
            $fileId
        );

        $file = $response->json();

        if (! is_array($file) || ! $this->isMedia((string) ($file['mimeType'] ?? ''))) {
            return null;
        }

        return $file;
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function request(array $query, ?string $fileId = null): Response
    {
        $apiKey = config('services.google.drive_api_key');

        if (! $apiKey) {
            throw new RuntimeException('GOOGLE_DRIVE_API_KEY belum diset di .env.');
        }

        $url = $fileId ? self::FILES_ENDPOINT.'/'.$fileId : self::FILES_ENDPOINT;

        $response = Http::timeout(60)
            ->get($url, array_filter($query, fn ($value) => $value !== null && $value !== '') + ['key' => $apiKey]);

        if ($response->failed()) {
            $message = $response->json('error.message') ?: $response->body();

            throw new RuntimeException('Google Drive API error: '.$message);
        }

        return $response;
    }

    private function isMedia(string $mimeType): bool
    {
        return str_starts_with($mimeType, 'image/') || str_starts_with($mimeType, 'video/');
    }
}
