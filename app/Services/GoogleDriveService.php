<?php

namespace App\Services;

use App\Jobs\CompressDriveImage;
use App\Models\Client;
use App\Models\ClientDriveSource;
use App\Support\ImageVariant;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Semua komunikasi dengan Google Drive ada di sini.
 *
 * 1. parseLink()    : link yang diketik admin → ID folder/file.
 * 2. syncToClient() : isi semua link Drive klien → tabel client_assets (+ pilih cover).
 * 3. Foto yang belum dikompres dimasukkan ke antrean CompressDriveImage.
 *
 * Dipanggil hanya saat admin menyimpan/sync klien dan saat seeding, tidak saat pengunjung membuka halaman.
 */
class GoogleDriveService
{
    private const FILES_ENDPOINT = 'https://www.googleapis.com/drive/v3/files';

    private const FOLDER_MIME = 'application/vnd.google-apps.folder';

    /**
     * Bentuk link yang dikenali, beserta tipenya.
     */
    private const LINK_PATTERNS = [
        '#/folders/([a-zA-Z0-9_-]+)#' => 'folder',   // https://drive.google.com/drive/folders/ID
        '#/file/d/([a-zA-Z0-9_-]+)#' => 'file',      // https://drive.google.com/file/d/ID/view
        '#[?&]id=([a-zA-Z0-9_-]+)#' => 'file',       // https://drive.google.com/open?id=ID
        '#^([a-zA-Z0-9_-]{20,})$#' => 'folder',      // ID saja
    ];

    /**
     * @return array{id: ?string, type: ?string}
     */
    public function parseLink(string $url): array
    {
        foreach (self::LINK_PATTERNS as $pattern => $type) {
            if (preg_match($pattern, trim($url), $matches)) {
                return ['id' => $matches[1], 'type' => $type];
            }
        }

        return ['id' => null, 'type' => null];
    }

    /**
     * Sinkronkan semua link Drive klien ke tabel client_assets. Mengembalikan jumlah aset klien.
     */
    public function syncToClient(Client $client): int
    {
        $sources = $client->driveSources()->get();

        if ($sources->isEmpty()) {
            throw new RuntimeException('Belum ada link Google Drive untuk klien ini.');
        }

        foreach ($sources as $source) {
            $this->syncSource($client, $source);
        }

        // Cover otomatis: foto pertama (atau video pertama kalau tidak ada foto).
        if (! $client->cover_drive_file_id) {
            $client->cover_drive_file_id = $client->assets()
                ->orderByRaw("file_type = 'photo' desc")
                ->orderBy('sort_order')
                ->value('drive_file_id');
        }

        $client->drive_synced_at = now();
        $client->save();

        $this->queueCompression($client);

        return $client->assets()->count();
    }

    /**
     * Simpan semua foto/video dari satu link ke database, urut nama file, dan hapus yang sudah tidak ada di Drive.
     */
    private function syncSource(Client $client, ClientDriveSource $source): void
    {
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
                    'file_type' => str_starts_with($file['mimeType'], 'video/') ? 'video' : 'photo',
                    'alt' => $file['name'] ?? $client->client_name,
                    'sort_order' => $index,
                ]
            );
        }

        $client->assets()
            ->where('client_drive_source_id', $source->id)
            ->whereNotIn('drive_file_id', $files->pluck('id'))
            ->delete();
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
     * Semua foto/video di dalam folder, termasuk subfolder.
     *
     * @return array<int, array<string, mixed>>
     */
    private function listFolder(string $folderId): array
    {
        $files = [];
        $pageToken = null;

        // Google memberi maksimal 1000 file per halaman; ambil terus sampai habis.
        do {
            $payload = $this->request([
                'q' => "'{$folderId}' in parents and trashed = false",
                'fields' => 'nextPageToken, files(id, name, mimeType)',
                'pageSize' => 1000,
                'pageToken' => $pageToken,
                'supportsAllDrives' => 'true',
                'includeItemsFromAllDrives' => 'true',
            ])->json();

            foreach ($payload['files'] ?? [] as $file) {
                $mimeType = $file['mimeType'] ?? '';

                if ($mimeType === self::FOLDER_MIME) {
                    $files = array_merge($files, $this->listFolder($file['id']));
                } elseif ($this->isMedia($mimeType)) {
                    $files[] = $file;
                }
            }

            $pageToken = $payload['nextPageToken'] ?? null;
        } while ($pageToken);

        return $files;
    }

    /**
     * Satu file Drive, atau null kalau bukan foto/video.
     *
     * @return array<string, mixed>|null
     */
    private function getFile(string $fileId): ?array
    {
        $file = $this->request(['fields' => 'id, name, mimeType', 'supportsAllDrives' => 'true'], $fileId)->json();

        return is_array($file) && $this->isMedia($file['mimeType'] ?? '') ? $file : null;
    }

    /**
     * Kirim permintaan ke Google Drive API. Error dari Google diteruskan sebagai pesan yang bisa dibaca admin.
     *
     * @param  array<string, mixed>  $query
     */
    private function request(array $query, ?string $fileId = null): Response
    {
        $apiKey = config('services.google.drive_api_key');

        if (! $apiKey) {
            throw new RuntimeException('GOOGLE_DRIVE_API_KEY belum diset di .env.');
        }

        $url = $fileId ? self::FILES_ENDPOINT.'/'.$fileId : self::FILES_ENDPOINT;

        $response = Http::timeout(60)->get($url, array_filter($query) + ['key' => $apiKey]);

        if ($response->failed()) {
            throw new RuntimeException('Google Drive API error: '.($response->json('error.message') ?: $response->body()));
        }

        return $response;
    }

    private function isMedia(string $mimeType): bool
    {
        return str_starts_with($mimeType, 'image/') || str_starts_with($mimeType, 'video/');
    }
}
