<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class Login extends Component
{
    public $email    = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email'    => 'required|email',
        'password' => 'required|min:8',
    ];

    public function login()
    {
        $this->validate();

        // Check if user exists and is inactive before attempting auth
        $user = User::where('email', $this->email)->first();

        if ($user && $user->status === 'inactive') {
            $this->password = '';
            $this->addError('email', 'account_pending_approval');
            return;
        }

        if (Auth::attempt(
            ['email' => $this->email, 'password' => $this->password],
            $this->remember
        )) {
            request()->session()->regenerate();
            return redirect()->intended('/');
        }

        $this->password = '';
        $this->addError('email', 'invalid_credentials');
    }

    public function render()
    {
        return view('livewire.users.login');
    }
}