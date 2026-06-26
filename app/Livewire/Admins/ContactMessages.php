<?php

namespace App\Livewire\Admins;

use Livewire\Component;
use App\Models\contact_messages_table;

class ContactMessages extends Component
{
    public $selectedMessage = null;

    public function open($id)
    {
        $this->selectedMessage = contact_messages_table::findOrFail($id);
        // mark as read
        $this->selectedMessage->update(['status' => 'read']);
    }

    public function close()
    {
        $this->selectedMessage = null;
    }

    public function delete($id)
    {
        contact_messages_table::findOrFail($id)->delete();
        $this->selectedMessage = null;
    }

    public function render()
    {
        return view('livewire.admins.contact-messages', [
            'messages' => contact_messages_table::latest()->get(),
            'unreadCount' => contact_messages_table::where('status', 'unread')->count(),
        ]);
    }
}