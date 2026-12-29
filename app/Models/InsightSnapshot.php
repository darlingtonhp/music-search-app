<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsightSnapshot extends Model
{
    protected $fillable = ['lastfm_username', 'taken_on', 'top_ten_share', 'exploration_share'];
}
