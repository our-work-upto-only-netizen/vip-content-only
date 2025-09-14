<?php

namespace App\Livewire\Frontend\Vip;

use Livewire\Component;
use App\Models\Video;
use App\Models\PersonFolder;
use Illuminate\Support\Facades\Auth;
use App\Helpers\StorjHelper;
use App\Models\Comment;

class PreviewVideo extends Component
{
    public $video_id;
    public $playingVideo;
    public $personFolder;
    public $videos;
    public $playing = true; // Auto-play when preview page loads
    public $showAdBanner = false;
    public $showAdModal = false;
    public $adCompleted = false;
    public $isLiked = false;
    public $showShareModal = false;
    public $showReportModal = false;
    public $likeCount = 0;

    public $showAd = 1;

    public function mount($id)
    {
        $this->video_id = $id;
        $this->playingVideo = Video::findOrFail($id);
        $this->likeCount = $this->playingVideo->likes;
        $this->playingVideo->increment('views');

        // Replace paths with temporary Storj URLs
        $this->playingVideo->video_path = StorjHelper::getTemporaryUrl($this->playingVideo->video_path);
        $this->playingVideo->thumbnail_path = StorjHelper::getTemporaryUrl($this->playingVideo->thumbnail_path);

        $this->personFolder = $this->playingVideo->personFolder;

        $this->videos = Video::where('person_folder_id', $this->playingVideo->person_folder_id)
            ->where('id', '!=', $id)
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($video) {
                $video->video_path = StorjHelper::getTemporaryUrl($video->video_path);
                $video->thumbnail_path = StorjHelper::getTemporaryUrl($video->thumbnail_path);
                return $video;
            });

        $this->showAdBanner = rand(0, 1) === 1;
        $this->showAdModal = rand(0, 9) < 7;
    }
    public function closeVideo()
    {
        $this->dispatch('videoClosed');
        $this->playingVideo = null;
        $this->playing = false;
        $this->showAdModal = false;

        // Optionally redirect back or to another page
        // return redirect()->route('vip.folder', $this->personFolder->id);
    }

    public function reportVideo()
    {
        if (!Auth::check()) {
            return;
        }

        // Implement your reporting logic here
        // Example:
        // Report::create([
        //     'user_id' => Auth::id(),
        //     'video_id' => $this->playingVideo->id,
        //     'reason' => 'Reported content'
        // ]);

        $this->dispatch('notify', message: 'Video has been reported. Thank you!');
    }

    public function completeAd()
    {
        $this->showAdModal = false;
        $this->adCompleted = true;
        $this->dispatch('adCompleted');
    }

    public function closeAd()
    {
    }


    public function toggleLike()
    {
        if (!Auth::check()) {
            return; // or throw an error / redirect to login
        }

        $video = Video::findOrFail($this->video_id);
        $userId = Auth::id();

        // Check if user already liked this video
        $comment = Comment::where('video_id', $video->id)
            ->where('user_id', $userId)
            ->first();

        if ($comment) {
            // Toggle like
            $comment->is_liked = !$comment->is_liked;
            $comment->save();
        } else {
            // If no record yet, create a new one as liked
            Comment::create([
                'user_id' => $userId,
                'video_id' => $video->id,
                'is_liked' => true,
            ]);
        }

        // Optionally recalc total likes
        $video->likes = Comment::where('video_id', $video->id)
            ->where('is_liked', true)
            ->count();
        $video->save();

        // Refresh component state
        $this->mount($this->video_id);
    }


    public function showReportModal()
    {
    }



    public function skipAd()
    {
        $this->showAdModal = false;
        $this->dispatch('adCompleted');
    }

    public function playRelatedVideo($videoId)
    {
        $this->playingVideo = Video::findOrFail($videoId);
        $this->playingVideo->increment('views');
        $this->playing = true;
        $this->showAdModal = rand(0, 9) < 7; // 70% chance for ad

        // Scroll to player
        $this->dispatch('scrollToPlayer');
    }

    public function render()
    {
        return view('livewire.frontend.vip.preview-video');
    }
}
