<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploader extends Component
{
    use WithFileUploads;

    public $video;
    public $uploadProgress = 0;
    public $uploadComplete = false;
    public $fileUrl = '';
    public $error = '';

    public function uploadVideo()
    {
        $this->reset(['uploadProgress', 'uploadComplete', 'fileUrl', 'error']);

        $this->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:102400', // 100MB max
        ]);

        try {
            $originalName = $this->video->getClientOriginalName();
            $extension = $this->video->getClientOriginalExtension();
            $fileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $extension;

            $path = $this->video->storeAs(
                'videos/',
                $fileName,
                'wasabi'
            );

            $this->fileUrl = Storage::disk('wasabi')->url($path);
            $this->uploadComplete = true;

            session()->flash('message', 'Video uploaded successfully!');
        } catch (\Exception $e) {
            $this->error = 'Upload failed: ' . $e->getMessage();
            logger()->error('Wasabi upload error: ' . $e->getMessage());
        }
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


    // =========== get video url ==============
    public $videos = [];

    public function mount()
    {
        $this->loadVideos();
    }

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

                dd($this->videos);
        } catch (\Exception $e) {
            $this->error = 'Failed to load videos: ' . $e->getMessage();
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

    // =========== delete video ==============
    public function deleteVideo($path)
    {
        try {
            Storage::disk('wasabi')->delete($path);
            $this->loadVideos(); // Refresh the list
            session()->flash('message', 'Video deleted successfully!');
        } catch (\Exception $e) {
            $this->error = 'Failed to delete video: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.file-uploader');
    }
}
