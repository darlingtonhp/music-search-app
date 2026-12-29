<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedArtist extends Model
{
    protected $fillable = ['name', 'url', 'reason', 'listened_at', 'auto_mark'];

    protected function casts(): array
    {
        return ['listened_at' => 'datetime'];
    }
}
