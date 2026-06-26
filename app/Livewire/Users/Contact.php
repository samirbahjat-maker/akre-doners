<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\contact_messages_table;

class Contact extends Component
{
    public string $name    = '';
    public string $email   = '';
    public string $subject = '';
    public string $message = '';

    protected $rules = [
        'name'    => 'required|string|min:2|max:100',
        'email'   => 'required|email|max:100',
        'subject' => 'required|string|min:3|max:150',
        'message' => 'required|string|min:10|max:2000',
    ];

    public function send()
    {
        $this->validate();

        contact_messages_table::create([
            'name'    => $this->name,
            'email'   => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        $this->reset(['name', 'email', 'subject', 'message']);

        $this->dispatch(
            'alert',
            type: 'success',
            title: __('word.success'),
            text: __('word.message_sent_successfully'),
            icon: 'success',
            postion: 'center',
            timer: 3000
        );

        return redirect()->route('usercontact');
    }

    public function render()
    {
        return view('livewire.users.contact');
    }
}
