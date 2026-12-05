<?php

namespace App\Models;

use App\Support\ImageVariant;
use Database\Factories\ClientAssetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientAsset extends Model
{
    /** @use HasFactory<ClientAssetFactory> */
    use HasFactory;

    protected $fillable = [
        'client_id',
        'source',
        'drive_file_id',
        'client_drive_source_id',
        'mime_type',
        'file_type',
        'alt',
        'sort_order',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function getUrlAttribute(): string
    {
        if (! $this->drive_file_id) {
            return '';
        }

        if ($this->file_type === 'video') {
            return $this->embed_url;
        }

        return $this->cachedDriveImage(ImageVariant::FEATURE_WIDTH)
            ?? ImageVariant::googleDriveUrl($this->drive_file_id, ImageVariant::FEATURE_WIDTH);
    }

    public function getEmbedUrlAttribute(): string
    {
        return $this->drive_file_id
            ? 'https://drive.google.com/file/d/'.$this->drive_file_id.'/preview'
            : '';
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (! $this->drive_file_id) {
            return '';
        }

        return $this->cachedDriveImage(ImageVariant::THUMBNAIL_WIDTH)
            ?? ImageVariant::googleDriveUrl($this->drive_file_id, ImageVariant::THUMBNAIL_WIDTH);
    }

    public function getCollageUrlAttribute(): string
    {
        if (! $this->drive_file_id || $this->file_type === 'video') {
            return $this->url;
        }

        return $this->cachedDriveImage(ImageVariant::COLLAGE_WIDTH)
            ?? ImageVariant::googleDriveUrl($this->drive_file_id, ImageVariant::COLLAGE_WIDTH);
    }

    public function getPreviewUrlAttribute(): string
    {
        if (! $this->drive_file_id || $this->file_type === 'video') {
            return $this->url;
        }

        return ImageVariant::googleDrivePreviewUrl($this->drive_file_id);
    }

    public function getDownloadUrlAttribute(): string
    {
        return $this->drive_file_id
            ? ImageVariant::googleDriveDownloadUrl($this->drive_file_id)
            : '';
    }

    public function cachedDriveImage(int $width): ?string
    {
        if (! $this->drive_file_id) {
            return null;
        }

        return ImageVariant::publicUrl(ImageVariant::driveCachePath($this->drive_file_id, $width))
            ?? ImageVariant::publicUrl(ImageVariant::legacyDriveCachePath($this->drive_file_id, $width));
    }
}
