<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\Attributes\Session;

class Usersnotificatnibil extends Component
{
    // Persists across polls using the session
    #[Session]
    public int $previousCount = -1;

    public function markRead(string $id): void
    {
        $notif = auth()->user()->notifications()->findOrFail($id);
        $notif->markAsRead();
        $this->previousCount = auth()->user()->unreadNotifications()->count();
    }

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
        $this->previousCount = 0;
    }

    public function render()
    {
        $unread = auth()->user()->unreadNotifications()->latest()->take(10)->get();
        $count  = auth()->user()->unreadNotifications()->count();

        // -1 means first load — set baseline silently, no alert
        if ($this->previousCount === -1) {
            $this->previousCount = $count;
        }
        // Count went up since last poll → fire the alert
        elseif ($count > $this->previousCount) {
            $this->dispatch('user-new-notification', [
                'title' => '🚨 Emergency Alert',
                'text'  => 'You have a new blood donation request!',
                'icon'  => 'warning',
                'timer' => 8000,
            ]);
            $this->previousCount = $count;
        }
        // Count went down (user read something) → just sync
        elseif ($count < $this->previousCount) {
            $this->previousCount = $count;
        }

        return view('livewire.users.usersnotificatnibil', compact('unread', 'count'));
    }
}