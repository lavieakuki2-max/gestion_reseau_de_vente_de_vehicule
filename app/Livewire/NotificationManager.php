<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class NotificationManager extends Component
{
    use WithPagination;

    public function render()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        
        return view('livewire.notification-manager', [
            'notifications' => $notifications
        ])->layout('layouts.app');
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $this->dispatch('refreshNotifications');
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->dispatch('refreshNotifications');
    }

    public function deleteNotification($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->delete();
            $this->dispatch('refreshNotifications');
        }
    }

    public function readAndRedirect($notificationId, $url)
    {
        $this->markAsRead($notificationId);
        return redirect($url);
    }
}
