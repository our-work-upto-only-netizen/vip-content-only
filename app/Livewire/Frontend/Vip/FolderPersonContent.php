<?php

namespace App\Livewire\Frontend\Vip;

use Livewire\Component;
use App\Models\Video;
use App\Models\PersonFolder;
use Illuminate\Support\Facades\Storage;

class FolderPersonContent extends Component
{
    public $personFolder;
    public $videos;

    public function mount($id)
    {
        $this->personFolder = PersonFolder::findOrFail($id);
        $this->videos = Video::where('person_folder_id', $id)->latest()->get();

        foreach ($this->videos as $video) {
            if ($video->video_path) {
                $video->temporary_video_url = Storage::disk('storj')->temporaryUrl(
                    $video->video_path,
                    now()->addHours(3)
                );
            } else {
                $video->temporary_video_url = null;
            }

            if ($video->thumbnail_path) {
                $video->temporary_thumbnail_url = Storage::disk('storj')->temporaryUrl(
                    $video->thumbnail_path,
                    now()->addHours(3)
                );
            } else {
                $video->temporary_thumbnail_url = null;
            }
        }
    }
    public $playingVideo = null;

    public function playVideo($videoId)
    {
        $this->playingVideo = Video::find($videoId);
        $this->playingVideo->increment('views');
        $this->dispatch('videoSelected', videoId: $videoId);
    }

    public function closeVideo()
    {
        $this->dispatch('videoClosed');
        $this->playingVideo = null;
    }

    public function render()
    {
        return view('livewire.frontend.vip.folder-person-content');
    }
}
