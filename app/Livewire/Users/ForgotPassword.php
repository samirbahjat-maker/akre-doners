<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

#[Layout('layouts.app')] // 👈 change this to your actual layout name
class ForgotPassword extends Component
{
    public string $step                     = 'email';
    public string $email                    = '';
    public string $enteredCode              = '';
    public string $newPassword              = '';
    public string $newPassword_confirmation = '';

    public function sendCode()
    {
        $this->validate(['email' => 'required|email|exists:users,email']);

        $code = rand(100000, 999999);
        Cache::put('fp_code_' . $this->email, $code, now()->addMinutes(15));

        Mail::raw("Your password reset code is: $code", function ($m) {
            $m->to($this->email)->subject('Password Reset Code');
        });

        session()->flash('fp_success', 'Reset code sent! Check your email.');
        $this->step = 'code';
    }

    public function verifyCode()
    {
        $this->validate(['enteredCode' => 'required|digits:6']);

        $cached = Cache::get('fp_code_' . $this->email);

        if (!$cached || (string) $cached !== $this->enteredCode) {
            $this->addError('enteredCode', 'Invalid or expired code.');
            return;
        }

        $this->step = 'reset';
    }

    public function resendCode()
    {
        $this->sendCode();
    }

    public function resetPassword()
    {
        $this->validate([
            'newPassword' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $this->email)->firstOrFail();
        $user->update(['password' => Hash::make($this->newPassword)]);

        Cache::forget('fp_code_' . $this->email);

        $this->step = 'done';
    }

    public function render()
    {
        return view('livewire.users.forgot-password');
    }
}