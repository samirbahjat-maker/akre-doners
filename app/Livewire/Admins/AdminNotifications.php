<?php

namespace App\Livewire\Admins;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AdminNotifications extends Component
{
    public $notificationsCount = 0;

    private function getRequestedNotifications()
    {
        return Auth::guard('admin')->user()
            ->unreadNotifications
            ->filter(fn($notification) => 
                isset($notification->data['status']) && 
                $notification->data['status'] === 'requested'
            );
    }

    public function markAllAsRead()
    {
        $this->getRequestedNotifications()->each->markAsRead();
    }

    public function markAsRead($id)
    {
        $user = Auth::guard('admin')->user();

        $notification = $user->notifications()
            ->whereJsonContains('data->status', 'requested')
            ->find($id);

        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function render()
    {
        $newNotifications = $this->getRequestedNotifications();

        if ($newNotifications->count() > $this->notificationsCount) {
            $this->notificationsCount = $newNotifications->count();

            $this->dispatch(
                'alert',
                type: 'warning',
                title: __('word.new_request'),
                text: __('word.new_recipient_request_received'),
                icon: 'warning',
                position: 'center',
                timer: 8000
            );
        } else {
            $this->notificationsCount = $newNotifications->count();
        }

        return view(
            'livewire.admins.admin-notifications',
            ['notifications' => $newNotifications]
        );
    }
}