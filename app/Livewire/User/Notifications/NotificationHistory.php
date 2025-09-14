<?php

namespace App\Livewire\User\Notifications;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationHistory extends Component
{
    public function render()
    {
        $notifications = Notification::where('user_id', Auth::user()->id)->paginate(25);

        return view('livewire.user.notifications.notification-history', [
            'notifications' => $notifications
        ])->layout('components.layouts.user_app');
    }
}
