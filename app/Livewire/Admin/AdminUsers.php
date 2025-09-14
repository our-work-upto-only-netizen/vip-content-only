<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AdminUsers extends Component
{
    use WithPagination;

    public function render()
    {
        // Don't convert to array!
        $users = User::where('is_admin', '!=', 1)->paginate(25);
        
        return view('livewire.admin.admin-users', [
            'users' => $users, // This must be the paginator object
        ])->layout('components.layouts.admin_app');
    }


    /* 
        => Other Functions
    */

    public function deleteUser($index)
    {
        unset($this->users[$index]);
        $this->users = array_values($this->users);
        session()->flash('message', 'User deleted successfully');
    }

    public function editUser($index)
    {
        $userId = $this->users[$index]['id'];
        session()->flash('message', "Editing user: $userId");
    }
}
