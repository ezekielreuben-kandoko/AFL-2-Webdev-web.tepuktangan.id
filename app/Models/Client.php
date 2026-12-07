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
        'client_type',
        'month_date',
        'cover_image',
        'cover_drive_file_id',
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
        return $this->assetsOfType('video');
    }

    public function photos(): HasMany
    {
        return $this->assetsOfType('photo');
    }

    private function assetsOfType(string $fileType): HasMany
    {
        return $this->assets()
            ->where('file_type', $fileType)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Cover yang diupload manual didahulukan, lalu cover dari Google Drive.
     */
    public function getCoverUrlAttribute(): ?string
    {
        $uploadedCoverUrl = $this->cover_image ? ImageVariant::publicUrl($this->cover_image) : null;

        return $uploadedCoverUrl ?? ($this->cover_drive_file_id
            ? ImageVariant::driveUrl($this->cover_drive_file_id, ImageVariant::COVER_WIDTH)
            : null);
    }

    /**
     * Samakan link Google Drive klien dengan daftar ini. Link yang tidak ada lagi dihapus beserta asetnya.
     *
     * @param  list<array{url: string, id: string, type: string}>  $links
     */
    public function replaceDriveSources(array $links): void
    {
        foreach ($links as $sortOrder => $link) {
            $this->driveSources()->updateOrCreate(
                ['drive_id' => $link['id']],
                ['url' => $link['url'], 'link_type' => $link['type'], 'sort_order' => $sortOrder]
            );
        }

        // Aset dari link yang dihapus ikut terhapus lewat foreign key cascade.
        $this->driveSources()->whereNotIn('drive_id', array_column($links, 'id'))->delete();
    }
}
