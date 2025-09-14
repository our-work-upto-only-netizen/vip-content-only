<?php

namespace App\Livewire\Admin\Persons;

use App\Models\Video;
use Livewire\Component;

use Livewire\WithFileUploads;
use App\Models\PersonFolder;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    // edit video
    public $video;
    public $videos = [];
    public $uploadProgress = 0;
    public $uploadComplete = false;
    public $fileUrl = '';
    public $error = '';

    public function mount($person_folder_id)
    {
        $this->person_folder_id = $person_folder_id;
        $this->personFolder = PersonFolder::findOrFail($person_folder_id);

        // Load existing videos
        $this->loadVideos();
    }

    public function getRules()
    {
        return [
            'video' => [
                'required',
                'file',
                'max:102400', // 100MB
                function ($attribute, $value, $fail) {
                    $validExtensions = ['mp4', 'mov', 'avi'];
                    $extension = strtolower($value->getClientOriginalExtension());

                    if (!in_array($extension, $validExtensions)) {
                        $fail("The video must be a file of type: " . implode(', ', $validExtensions));
                    }
                }
            ],
        ];
    }

    // ========= Video Management Functions ==============
    public function loadVideos()
    {
        try {
            $files = Storage::disk('wasabi')->files('videos');


            $this->videos = collect($files)
                ->filter(fn($file) => preg_match('/\.(mp4|mov|avi)$/i', $file))
                ->map(function ($file) {
                    return [
                        'name' => basename($file),
                        'url' => Storage::disk('wasabi')->url($file),
                        'path' => $file,
                        'size' => $this->formatSize(Storage::disk('wasabi')->size($file)),
                        'last_modified' => Storage::disk('wasabi')->lastModified($file),
                    ];
                })
                ->toArray();
        } catch (\Exception $e) {
            $this->error = 'Failed to load videos: ' . $e->getMessage();
            dd($this->error); // Debugging line, can be removed later     
        }
    }

    private function formatSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }


    // ========== Video Player Functions ==============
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
            'videoFile' => $this->editing ? 'nullable' : 'required|file|mimes:mp4,mov,avi|max:2004800',
            'thumbnailFile' => 'nullable|image|max:5120',
            'tags' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'visibility' => 'required|in:public,private,unlisted',
            'allow_comments' => 'boolean',
            'featured' => 'boolean',
        ]);

        $videoPath = $this->videoFile ?  $this->videoFile->store('videos', 'public') : null;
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


            try {
                $originalName = $this->videoFile->getClientOriginalName();
                $extension = $this->videoFile->getClientOriginalExtension();
                $fileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $extension;

                // Upload video to Wasabi
                $path = $this->videoFile->storeAs('videos', $fileName, 'wasabi');

                // Set public visibility
                Storage::disk('wasabi')->setVisibility($path, 'public');

                // Get URL
                $this->fileUrl = Storage::disk('wasabi')->url($path);
                $this->uploadComplete = true;

                session()->flash('message', 'Video uploaded successfully!');
            } catch (\Exception $e) {
                $this->error = 'Upload failed: ' . $e->getMessage();
                logger()->error('Wasabi upload error: ' . $e->getMessage());
            }



            session()->flash('message', 'Video uploaded successfully!');
        }

        $this->resetFields();
        flash()->success('Video saved successfully.');
        $this->dispatch('close-upload-modal');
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

    public function render()
    {

        $this->personFolder = PersonFolder::findOrFail($this->person_folder_id);
        // dd($this->personFolder);
        // $videos = Video::where('person_folder_id', $this->person_folder_id)->latest()->get();
        return view('livewire.admin.persons.manage-person-folders')->layout('components.layouts.admin_app');

        // return view('livewire.admin.persons.manage-person-folders', [
        //     'videos' => $videos,
        // ])->layout('components.layouts.admin_app');
    }
}
