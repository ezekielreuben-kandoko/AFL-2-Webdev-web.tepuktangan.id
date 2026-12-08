<?php

namespace App\Models;

use App\Services\GoogleDriveService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Client extends Model
{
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
        return $this->assets()->where('file_type', 'video')->orderBy('sort_order')->orderBy('id');
    }

    public function photos(): HasMany
    {
        return $this->assets()->where('file_type', 'photo')->orderBy('sort_order')->orderBy('id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->cover_image && Storage::disk('public')->exists($this->cover_image)) {
            return asset('storage/'.$this->cover_image);
        }

        if ($this->cover_drive_file_id) {
            return 'https://lh3.googleusercontent.com/d/'.$this->cover_drive_file_id.'=w800-rw';
        }

        return null;
    }

    public function replaceDriveSources(array $urls): void
    {
        $drive = app(GoogleDriveService::class);
        $driveIds = [];

        foreach ($urls as $sortOrder => $url) {
            $link = $drive->parseLink($url);
            $driveIds[] = $link['id'];

            $this->driveSources()->updateOrCreate(
                ['drive_id' => $link['id']],
                ['url' => $url, 'link_type' => $link['type'], 'sort_order' => $sortOrder]
            );
        }

        $this->driveSources()->whereNotIn('drive_id', $driveIds)->delete();
    }
}
