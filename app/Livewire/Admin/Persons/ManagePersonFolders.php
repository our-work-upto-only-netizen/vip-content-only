<?php

namespace App\Livewire\Admin\Persons;

use App\Models\Video;
use Livewire\Component;

use Livewire\WithFileUploads;
use App\Models\PersonFolder;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;

class ManagePersonFolders extends Component
{
    use WithFileUploads;

    public $person_folder_id;
    public $personFolder;

    public $title, $description, $videoFile, $thumbnailFile, $tags;
    public $editing = false;
    public $editIndex = null;

    public $category_id;
    public $visibility = 'public';
    public $allow_comments = true;
    public $featured = false;

    public $currentVideoUrl = '';
    public $playingVideoId = null;
    public $deleteId = null;

    public function mount($person_folder_id)
    {
        $this->person_folder_id = $person_folder_id;
        $this->personFolder = PersonFolder::findOrFail($person_folder_id);
    }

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

        // $videoPath = $this->videoFile ? $this->videoFile->store('videos', 'public') : null;
        // $thumbnailPath = $this->thumbnailFile ? $this->thumbnailFile->store('thumbnails', 'public') : null;

        // ======== Use Original File Names ========
        $videoPath = null;
        $thumbnailPath = null;

        if ($this->videoFile) {
            $originalVideoName = $this->videoFile->getClientOriginalName();
            $videoPath = $this->videoFile->storeAs('videos', $originalVideoName, 'storj');
        }

        if ($this->thumbnailFile) {
            $originalThumbName = $this->thumbnailFile->getClientOriginalName();
            $thumbnailPath = $this->thumbnailFile->storeAs('thumbnails', $originalThumbName, 'storj');
        }

        // $videoPath = $this->videoFile ? $this->videoFile->store('videos', 'storj') : null;
        // $thumbnailPath = $this->thumbnailFile ? $this->thumbnailFile->store('thumbnails', 'storj') : null;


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

        $this->resetFields();
        flash()->success('Video saved successfully.');
        $this->dispatch('close-upload-modal');
    }
    // 

    public function getVideoUrlAttribute()
    {
        return $this->video_path ? Storage::disk('storj')->url($this->video_path) : null;
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail_path ? Storage::disk('storj')->url($this->thumbnail_path) : null;
    }



    public function createVideo()
    {
        $this->resetFields();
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
        $this->visibility = $video->visibility;
        $this->allow_comments = $video->allow_comments;
        $this->featured = $video->featured;
    }

    public function updateVideo()
    {
        $this->saveVideo(); // same as save but smart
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

    private function resetFields()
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
            'visibility',
            'allow_comments',
            'featured'
        ]);
    }

    protected function generateTemporaryUrl($path, $minutes = 180)
    {
        if (!$path) return null;

        return Storage::disk('storj')->temporaryUrl(
            $path,
            now()->addMinutes($minutes)
        );
    }


    // new 
    // public function render()
    // {
    //     $this->personFolder = PersonFolder::findOrFail($this->person_folder_id);

    //     $videos = Video::where('person_folder_id', $this->person_folder_id)->latest()->get()->map(function ($video) {
    //         $video->video_url = $video->video_path ? Storage::disk('storj')->url($video->video_path) : null;
    //         $video->thumbnail_url = $video->thumbnail_path ? Storage::disk('storj')->url($video->thumbnail_path) : null;
    //         return $video;
    //     });


    //     return view('livewire.admin.persons.manage-person-folders', [
    //         'videos' => $videos,
    //     ])->layout('components.layouts.admin_app');
    // }


    public function render()
    {
        $this->personFolder = PersonFolder::findOrFail($this->person_folder_id);

        $videos = Video::where('person_folder_id', $this->person_folder_id)->latest()->get()->map(function ($video) {
            $video->video_url = $this->generateTemporaryUrl($video->video_path);
            $video->thumbnail_url = $this->generateTemporaryUrl($video->thumbnail_path);
            return $video;
        });

        // dd($videos);

        return view('livewire.admin.persons.manage-person-folders', [
            'videos' => $videos,
        ])->layout('components.layouts.admin_app');
    }

}
