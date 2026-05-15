<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Profilenav extends Component
{
    public $user;

     public function mount()
    {
        $this->user = Auth::user();
    }
    
    public function render()
    {
        return view('livewire.users.profilenav');
    }
}
