<?php

namespace App\Livewire\Frontend\Vip;

use Livewire\Component;
use App\Models\PersonFolder; // Add this

class FrontendVipContent extends Component
{

    public $personFolders;
    public $mostWatched;
    public $matureVideos;

    public function mount()
    {
        $this->personFolders = PersonFolder::latest()->take(3)->get();
        $this->mostWatched = \App\Models\PersonFolder::withCount([
            'videos as total_views' => function ($query) {
                $query->select(\DB::raw("SUM(views)"));
            }
        ])
            ->orderByDesc('total_views')
            ->take(3)
            ->get();


        $this->matureVideos = PersonFolder::with('matureVideos')
            ->withSum('matureVideos as total_views', 'views')
            ->orderByDesc('total_views')
            ->take(3)
            ->get();

        // dd($this->topFolders);
    }

    public function render()
    {
        return view('livewire.frontend.vip.frontend-vip-content');
    }
}
