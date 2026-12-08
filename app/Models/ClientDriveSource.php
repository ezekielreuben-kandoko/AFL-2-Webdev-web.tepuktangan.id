<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientDriveSource extends Model
{
    protected $fillable = [
        'url',
        'drive_id',
        'link_type',
        'sort_order',
    ];
}
