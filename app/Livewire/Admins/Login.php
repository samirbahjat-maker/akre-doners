<?php

namespace App\Livewire\Admins;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class Login extends Component
{
       public $email = '';
    public $password = '';
    public $remember = false;
     protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:8',
    ];
        public function login()
    {
        $this->validate();

        
        if (Auth::guard('admin')->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            request()->session()->regenerate();
            return redirect()->intended('/admins/home');
        }

        session()->flash('error', 'Invalid credentials.');
       

    }
    public function render()
    {
        return view('livewire.admins.login');
    }
}
