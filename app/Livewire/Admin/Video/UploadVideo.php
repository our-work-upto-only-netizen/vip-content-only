<?php

namespace App\Livewire\Admin\Video;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class UploadVideo extends Component
{

    use WithFileUploads;

    public $title;
    public $description;
    public $video;
    public $thumbnail;
    public $tags;
    public $category_id;
    public $visibility = 'public';
    public $allow_comments = true;
    public $featured = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'video' => 'required|file|mimes:mp4,mov,avi|max:204800',
        'thumbnail' => 'nullable|image|max:5120', // max 5MB
        'tags' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
        'visibility' => 'required|in:public,private,unlisted',
        'allow_comments' => 'boolean',
        'featured' => 'boolean',
    ];

    public function upload()
    {
        $this->validate();

        $videoPath = $this->video->store('videos', 'public');
        $thumbnailPath = $this->thumbnail ? $this->thumbnail->store('thumbnails', 'public') : null;

        Video::create([
            'user_id' => Auth::id(),
            'category_id' => $this->category_id,
            'title' => $this->title,
            'description' => $this->description,
            'video_path' => $videoPath,
            'thumbnail_path' => $thumbnailPath,
            'tags' => $this->tags,
            'visibility' => $this->visibility,
            'allow_comments' => $this->allow_comments,
            'featured' => $this->featured,
        ]);

        $this->reset(['title', 'description', 'video', 'thumbnail', 'tags', 'category_id', 'visibility', 'allow_comments', 'featured']);

        session()->flash('success', 'Video uploaded successfully!');
    }

    
    public function render()
    {
        $categories = \App\Models\Category::all();
        return view('livewire.admin.video.upload-video', compact('categories'))
            ->layout('components.layouts.admin_app'); // or 'layouts.app'
    }

}
