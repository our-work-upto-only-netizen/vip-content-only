<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',     // Folder/Person name
        'image',    // Optional: path to folder/person image
        // Add any other fields you need (e.g. description, slug)
    ];

    /**
     * Relationship: A person folder can have many videos.
     */
    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function matureVideos()
    {
        return $this->hasMany(Video::class)
            ->whereHas('category', function ($query) {
                $query->where('name', 'mature');
            });
    }
}
