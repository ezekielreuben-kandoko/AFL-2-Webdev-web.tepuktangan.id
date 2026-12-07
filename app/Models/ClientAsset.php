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
        'client_drive_source_id',
        'drive_file_id',
        'file_type',
        'alt',
        'sort_order',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Foto: gambar ukuran besar. Video: link player Google Drive.
     */
    public function getUrlAttribute(): string
    {
        return $this->file_type === 'video'
            ? $this->embed_url
            : $this->driveImageUrl(ImageVariant::FEATURE_WIDTH);
    }

    public function getEmbedUrlAttribute(): string
    {
        return $this->drive_file_id
            ? 'https://drive.google.com/file/d/'.$this->drive_file_id.'/preview'
            : '';
    }

    public function getThumbnailUrlAttribute(): string
    {
        return $this->driveImageUrl(ImageVariant::THUMBNAIL_WIDTH);
    }

    private function driveImageUrl(int $width): string
    {
        return $this->drive_file_id ? ImageVariant::driveUrl($this->drive_file_id, $width) : '';
    }
}
