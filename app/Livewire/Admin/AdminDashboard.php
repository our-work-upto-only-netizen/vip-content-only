<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Video;
use Livewire\Component;

class AdminDashboard extends Component
{
    public $videos;
    public $count = [
        'videos'    => '',
        'users'     => '',
    ];

    public function mount()
    {
        $this->count['videos'] = Video::all()->count();
        $this->count['users'] = User::where('is_admin', 0)->count();
    }

    public function render()
    {
        return view('livewire.admin.admin-dashboard')->layout('components.layouts.admin_app');
    }
}
