<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'category_id',
        'person_folder_id',
        'title',
        'description',
        'video_path',
        'thumbnail_path',
        // 'tags',
        'visibility',
        'allow_comments',
        'featured',
        'likes',
        'dislikes',
        'views',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTagsArrayAttribute()
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    // app/Models/Video.php
    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function personFolder()
    {
        return $this->belongsTo(PersonFolder::class);
    }



    public function comments()
    {
        return $this->hasMany(Comment::class);
    }


}
