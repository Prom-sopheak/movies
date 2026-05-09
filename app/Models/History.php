<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable = ['user_id', 'movie_id'];

    public function movie() {
        return $this->belongsTo(Movie::class);
    }
}