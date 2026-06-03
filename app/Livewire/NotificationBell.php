<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationBell extends Component
{
    public $unreadCount = 0;

    protected $listeners = ['refreshNotifications' => '$refresh'];

    public function mount()
    {
        $this->updateUnreadCount();
    }

    public function updateUnreadCount()
    {
        if (Auth::check()) {
            $this->unreadCount = Auth::user()->unreadNotifications()->count();
        }
    }

    public function render()
    {
        $this->updateUnreadCount();
        $notifications = Auth::check() ? Auth::user()->unreadNotifications()->take(5)->get() : [];
        
        return view('livewire.notification-bell', [
            'notifications' => $notifications
        ]);
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }
        $this->updateUnreadCount();
    }

    public function readAndRedirect($notificationId, $url)
    {
        $this->markAsRead($notificationId);
        return redirect($url);
    }
}
