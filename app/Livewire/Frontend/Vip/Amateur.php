<?php

namespace App\Livewire\Frontend\Vip;

use Livewire\Component;
use App\Models\PersonFolder; // Add this

class Amateur extends Component
{
    
    public $matureVideos;

    public function mount()
    {

        $this->matureVideos = PersonFolder::with('matureVideos')
            ->withSum('matureVideos as total_views', 'views')
            ->orderByDesc('total_views')
            ->take(3)
            ->get();

        // dd($this->topFolders);
    }
    public function render()
    {
        return view('livewire.frontend.vip.amateur');
    }
}
