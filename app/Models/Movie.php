<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    // ✅ បន្ថែមកូដផ្នែកនេះដើម្បីអនុញ្ញាតឱ្យបញ្ចូលទិន្នន័យបាន
    protected $fillable = [
        'title',
        'genre',
        'year',
        'rating',
        'poster',
        'description', // បើមាន field នេះក្នុង database
        'trailer', // ✅ បន្ថែមត្រង់នេះ
    ];

    // បន្ថែម function នេះនៅខាងក្រោម
public function favoritedBy() {
    return $this->belongsToMany(User::class, 'favorites');
}

// រឿងមួយ មាន Comments ច្រើន
public function comments() {
    return $this->hasMany(Comment::class)->latest(); // latest() ដើម្បីឱ្យ Comment ថ្មីនៅលើគេ
}

// រឿងមួយមានភាគច្រើន (One Movie has many Episodes)
    public function episodes() {
        return $this->hasMany(Episode::class);
    }
}