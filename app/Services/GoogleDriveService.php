<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleDriveService
{
    private const GOOGLE_API = 'https://www.googleapis.com/drive/v3/files';

    private const LINK_PATTERNS = [
        '#/folders/([a-zA-Z0-9_-]+)#' => 'folder',
        '#/file/d/([a-zA-Z0-9_-]+)#' => 'file',
        '#[?&]id=([a-zA-Z0-9_-]+)#' => 'file',
        '#^([a-zA-Z0-9_-]{20,})$#' => 'folder',
    ];

    public function parseLink(string $url): array
    {
        $url = trim($url);

        foreach (self::LINK_PATTERNS as $pattern => $type) {
            if (preg_match($pattern, $url, $matches)) {
                return ['id' => $matches[1], 'type' => $type];
            }
        }

        return ['id' => null, 'type' => null];
    }

    public function syncToClient(Client $client): int
    {
        $sources = $client->driveSources()->get();

        if ($sources->isEmpty()) {
            throw new RuntimeException('Belum ada link Google Drive untuk klien ini.');
        }

        foreach ($sources as $source) {
            if ($source->link_type === 'file') {
                $files = [$this->askGoogle(self::GOOGLE_API.'/'.$source->drive_id, ['supportsAllDrives' => 'true'])];
            } else {
                $files = $this->getFolder($source->drive_id);
            }

            $media = [];

            foreach ($files as $file) {
                if (str_starts_with($file['mimeType'], 'image/') || str_starts_with($file['mimeType'], 'video/')) {
                    $media[] = $file;
                }
            }

            usort($media, function (array $a, array $b): int {
                return strnatcasecmp($a['name'], $b['name']);
            });

            $fileIds = [];

            foreach ($media as $sortOrder => $file) {
                $fileIds[] = $file['id'];

                if (str_starts_with($file['mimeType'], 'video/')) {
                    $fileType = 'video';
                } else {
                    $fileType = 'photo';
                }

                $client->assets()->updateOrCreate(
                    ['drive_file_id' => $file['id']],
                    [
                        'client_drive_source_id' => $source->id,
                        'file_type' => $fileType,
                        'alt' => $file['name'],
                        'sort_order' => $sortOrder,
                    ]
                );
            }

            $client->assets()
                ->where('client_drive_source_id', $source->id)
                ->whereNotIn('drive_file_id', $fileIds)
                ->delete();
        }

        if ($client->cover_drive_file_id === null) {
            $firstPhoto = $client->photos()->value('drive_file_id');
            $firstVideo = $client->videos()->value('drive_file_id');

            if ($firstPhoto !== null) {
                $client->cover_drive_file_id = $firstPhoto;
            } else {
                $client->cover_drive_file_id = $firstVideo;
            }
        }

        $client->drive_synced_at = now();
        $client->save();

        return $client->assets()->count();
    }

    private function getFolder(string $folderId): array
    {
        $files = [];
        $nextPage = null;

        do {
            $answer = $this->askGoogle(self::GOOGLE_API, [
                'q' => "'".$folderId."' in parents and trashed = false",
                'pageSize' => 1000,
                'pageToken' => $nextPage,
                'supportsAllDrives' => 'true',
                'includeItemsFromAllDrives' => 'true',
            ]);

            foreach ($answer['files'] as $file) {
                if ($file['mimeType'] === 'application/vnd.google-apps.folder') {
                    $files = array_merge($files, $this->getFolder($file['id']));
                } else {
                    $files[] = $file;
                }
            }

            $nextPage = $answer['nextPageToken'] ?? null;
        } while ($nextPage !== null);

        return $files;
    }

    private function askGoogle(string $url, array $query): array
    {
        $apiKey = config('services.google.drive_api_key');

        if (! $apiKey) {
            throw new RuntimeException('GOOGLE_DRIVE_API_KEY belum diset di .env.');
        }

        $query['key'] = $apiKey;
        $response = Http::timeout(60)->get($url, $query);

        if ($response->failed()) {
            $errorMessage = $response->json('error.message');

            if (! $errorMessage) {
                $errorMessage = $response->body();
            }

            throw new RuntimeException('Google Drive API error: '.$errorMessage);
        }

        return $response->json();
    }
}
