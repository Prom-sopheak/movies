<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = ['movie_id', 'episode_number', 'title', 'video_url'];

    // ភាគនីមួយៗជារបស់រឿងមួយ
    public function movie() {
        return $this->belongsTo(Movie::class);
    }
}