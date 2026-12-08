<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_drive_source_id',
        'drive_file_id',
        'file_type',
        'alt',
        'sort_order',
    ];

    public function getUrlAttribute(): string
    {
        return 'https://lh3.googleusercontent.com/d/'.$this->drive_file_id.'=w1200-rw';
    }

    public function getThumbnailUrlAttribute(): string
    {
        return 'https://lh3.googleusercontent.com/d/'.$this->drive_file_id.'=w600-rw';
    }

    public function getEmbedUrlAttribute(): string
    {
        return 'https://drive.google.com/file/d/'.$this->drive_file_id.'/preview';
    }
}
