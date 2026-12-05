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

    public function cachedDriveImage(int $width): ?string
    {
        if (! $this->drive_file_id) {
            return null;
        }

        $path = 'drive/'.$this->drive_file_id.'-w'.$width.'.jpg';

        return ImageVariant::publicUrl($path);
    }
}
