<?php

namespace App\Livewire\User;

use App\Models\Transaction;
use Livewire\Component;

class UserDashboard extends Component
{
    public function render()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(25);
        return view('livewire.user.user-dashboard',
        ['transactions' => $transactions])->layout('components.layouts.user_app');
    }
}
