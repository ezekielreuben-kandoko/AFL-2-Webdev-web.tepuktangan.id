<?php

namespace App\Models;

use App\Support\ImageVariant;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory;

    protected $fillable = [
        'client_name',
        'cover_image',
        'cover_drive_file_id',
        'month_date',
        'client_type',
        'drive_folder_id',
        'drive_folder_url',
        'drive_link_type',
        'drive_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'drive_synced_at' => 'datetime',
        ];
    }

    public function assets(): HasMany
    {
        return $this->hasMany(ClientAsset::class);
    }

    public function driveSources(): HasMany
    {
        return $this->hasMany(ClientDriveSource::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(ClientAsset::class)
            ->where('file_type', 'video')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ClientAsset::class)
            ->where('file_type', 'photo')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->cover_image) {
            $variant = ImageVariant::path($this->cover_image, ImageVariant::COVER_WIDTH);

            $url = ImageVariant::publicUrl($variant)
                ?? ImageVariant::publicUrl($this->cover_image);

            if ($url) {
                return $url;
            }
        }

        if ($this->cover_drive_file_id) {
            return ImageVariant::driveUrl($this->cover_drive_file_id, ImageVariant::COVER_WIDTH);
        }

        return null;
    }
}
