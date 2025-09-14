<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;

use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminVideos extends Component
{
    use WithFileUploads;

    public $title, $description, $videoFile, $thumbnailFile, $tags;
    public $editing = false;
    public $editIndex = null;

    public $category_id, $person_folder_id;
    public $visibility = 'public';
    public $allow_comments = true;
    public $featured = false;


    public $currentVideoUrl = '';
    public $playingVideoId = null;
    public $deleteId = null;

    public function playInlineVideo($id)
    {
        $this->playingVideoId = $id;
        $this->dispatch('init-inline-plyr-' . $id);
    }


    public function saveVideo()
    {
        $this->validate([
            'title' => 'required|string|max:222',
            'description' => 'nullable|string|max:222',
            'videoFile' => $this->editing ? 'nullable' : 'required|file|mimes:mp4,mov,avi|max:204800',
            'thumbnailFile' => 'nullable|image|max:5120',
            'tags' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'visibility' => 'required|in:public,private,unlisted',
            'allow_comments' => 'boolean',
            'featured' => 'boolean',
        ]);


        // Store uploaded files if provided
        $videoPath = $this->videoFile ? $this->videoFile->store('videos', 'public') : null;
        $thumbnailPath = $this->thumbnailFile ? $this->thumbnailFile->store('thumbnails', 'public') : null;
        if ($this->editing) {
            $video = Video::find($this->editIndex);
            if ($video) {
                $video->update([
                    'title' => $this->title,
                    'description' => $this->description,
                    'tags' => $this->tags,
                    'thumbnail_path' => $thumbnailPath ?? $video->thumbnail_path,
                    'video_path' => $videoPath ?? $video->video_path,
                    'category_id' => $this->category_id,
                    'person_folder_id' => $this->person_folder_id,
                    'visibility' => $this->visibility,
                    'allow_comments' => $this->allow_comments,
                    'featured' => $this->featured,
                ]);
            }
            session()->flash('message', 'Video updated successfully!');
        } else {
            Video::create([
                'user_id' => Auth::id(),
                'category_id' => $this->category_id,
                'person_folder_id' => $this->person_folder_id,
                'title' => $this->title,
                'description' => $this->description,
                'video_path' => $videoPath,
                'thumbnail_path' => $thumbnailPath,
                'tags' => $this->tags,
                'visibility' => $this->visibility,
                'allow_comments' => $this->allow_comments,
                'featured' => $this->featured,
                'likes' => 0,
                'dislikes' => 0,
                'views' => 0,
            ]);
            session()->flash('message', 'Video uploaded successfully!');
        }

        $this->reset([
            'title',
            'description',
            'videoFile',
            'thumbnailFile',
            'tags',
            'editing',
            'editIndex',
            'category_id',
            'person_folder_id',
            'visibility',
            'allow_comments',
            'featured',
        ]);

        flash()->success('Video Uploaded successfully.');
        $this->dispatch('close-upload-modal');
    }

    public function createVideo()
    {
        $this->reset([
            'title',
            'description',
            'videoFile',
            'thumbnailFile',
            'tags',
            'editing',
            'editIndex',
            'category_id',
            'person_folder_id',
            'visibility',
            'allow_comments',
            'featured',
        ]);

        $this->dispatch('open-upload-modal');
    }

    public function openEditModal($id)
    {
        $video = Video::findOrFail($id);

        $this->editing = true;
        $this->editIndex = $id;

        $this->title = $video->title;
        $this->description = $video->description;
        $this->tags = $video->tags;
        $this->category_id = $video->category_id;
        $this->person_folder_id = $video->person_folder_id;
        $this->visibility = $video->visibility;
        $this->allow_comments = $video->allow_comments;
        $this->featured = $video->featured;
    }

    // public function editVideo($id)
    // {
    //     dd('Editing video with ID: ' );
    //     $video = Video::findOrFail($id);
    //     $this->editing = true;
    //     $this->editIndex = $id;
    //     $this->title = $video->title;
    //     $this->description = $video->description;
    //     $this->tags = $video->tags;
    //     $this->category_id = $video->category_id;
    //     $this->visibility = $video->visibility;
    //     $this->allow_comments = $video->allow_comments;
    //     $this->featured = $video->featured;
    //     $this->dispatch('open-upload-modal');
    // }

    public function updateVideo()
    {
        $this->validate([
            'title' => 'required|string|max:222',
            'description' => 'nullable|string|max:222',
            'videoFile' => 'nullable|file|mimes:mp4,mov,avi|max:204800',
            'thumbnailFile' => 'nullable|image|max:5120',
            'tags' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'visibility' => 'required|in:public,private,unlisted',
            'allow_comments' => 'boolean',
            'featured' => 'boolean',
        ]);

        $video = Video::find($this->editIndex);
        if (!$video) return;

        $videoPath = $this->videoFile ? $this->videoFile->store('videos', 'public') : $video->video_path;
        $thumbnailPath = $this->thumbnailFile ? $this->thumbnailFile->store('thumbnails', 'public') : $video->thumbnail_path;

        $video->update([
            'title' => $this->title,
            'description' => $this->description,
            'tags' => $this->tags,
            'thumbnail_path' => $thumbnailPath,
            'video_path' => $videoPath,
            'category_id' => $this->category_id,
            'person_folder_id' => $this->person_folder_id,
            'visibility' => $this->visibility,
            'allow_comments' => $this->allow_comments,
            'featured' => $this->featured,
        ]);


        $this->reset([
            'title',
            'description',
            'videoFile',
            'thumbnailFile',
            'tags',
            'editing',
            'editIndex',
            'category_id',
            'person_folder_id',
            'visibility',
            'allow_comments',
            'featured',
        ]);

        flash()->success('Video Uploaded successfully.');
        $this->dispatch('close-edit-modal');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function deleteVideo()
    {
        $video = Video::find($this->deleteId);
        if ($video) {
            $video->delete();
            session()->flash('message', 'Video deleted successfully!');
            flash()->success('Video deleted successfully.');
        }

        $this->deleteId = null;

        $this->dispatch('modal-hide', 'deleteModal');
    }

    public function selectVideo($url)
    {
        $this->currentVideoUrl = $url;
        $this->dispatch('load-new-video');
    }

    public function render()
    {
        $videos = Video::latest()->get();

        return view('livewire.admin.admin-videos', [
            'videos' => Video::latest()->get(),
        ])->layout('components.layouts.admin_app');
        // return view('livewire.admin.admin-videos')->layout('components.layouts.admin_app');
    }
}
