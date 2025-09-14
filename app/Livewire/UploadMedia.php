<?php


namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class UploadMedia extends Component
{
    use WithFileUploads;

    public $video;
    public $image;
    public $videoUrl;
    public $imageUrl;

    public function uploadVideo()
    {
        $this->validate([
            'video' => 'required|file|mimes:mp4,mov,avi|max:204800', // Max 200MB
        ]);

        $filename = uniqid() . '.' . $this->video->getClientOriginalExtension();

        $path = $this->video->storeAs('videos', $filename, 'storj');

        $this->videoUrl = Storage::disk('storj')->url($path);

        session()->flash('success', 'Video uploaded successfully!');
    }

    // public function upload()
    // {
    //     $this->validate([
    //         'video' => 'nullable|file|mimes:mp4,mov,avi|max:204800',
    //         'image' => 'nullable|image|max:5120',
    //     ]);

    //     if ($this->video) {
    //         $videoName = uniqid() . '.' . $this->video->getClientOriginalExtension();
    //         $videoPath = $this->video->storeAs('videos', $videoName, 'storj');
    //         $this->videoUrl = Storage::disk('storj')->url($videoPath);
    //     }

    //     if ($this->image) {
    //         $imageName = uniqid() . '.' . $this->image->getClientOriginalExtension();
    //         $imagePath = $this->image->storeAs('images', $imageName, 'storj');
    //         $this->imageUrl = Storage::disk('storj')->url($imagePath);
    //     }

    //     session()->flash('message', 'Upload successful!');
    // }

    public $videos = [];

    public function mount()
    {

        // // Fetch all video file paths from the 'videos' folder on the 'storj' disk
        $files = Storage::disk('storj')->files('videos');

        // Get all videos in the 'videos/' folder in Storj bucket
        $this->videos = collect(Storage::disk('storj')->files('videos'))->map(function ($file) {
            return Storage::disk('storj')->temporaryUrl($file, now()->addMinutes(120));
        })->toArray();



        // // Generate public URLs for each video
        // $this->videos = collect($files)->map(function ($file) {
        //     return Storage::disk('storj')->url($file);
        // })->toArray();
    }



    public function render()
    {
        return view('livewire.upload-media');
    }
}
