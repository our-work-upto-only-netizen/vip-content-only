<?php

namespace App\Livewire\Frontend\Vip;

use Livewire\Component;
use App\Models\PersonFolder; // Add this
class PersonFolders extends Component
{
    public $personFolders;
    public $mostWatched;
    public $matureVideos;

    public function mount()
    {
        $this->personFolders = PersonFolder::latest()->take(4)->get();
    }
    public function render()
    {
        return view('livewire.frontend.vip.person-folders');
    }
}
