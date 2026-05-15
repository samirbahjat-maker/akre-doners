<?php

namespace App\Livewire\Users;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;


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

        
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            request()->session()->regenerate();
            return redirect()->intended('/');
        }

        session()->flash('error', 'Invalid credentials.');
       

    }
    public function render()
    {
        return view('livewire.users.login');
    }
}
