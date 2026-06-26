<?php

namespace App\Livewire\Admins;

use App\Models\Admin;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class AdminForgotPassword extends Component
{
    public string $email                    = '';
    public string $enteredCode              = '';
    public string $newPassword              = '';
    public string $newPassword_confirmation = '';
    public string $step                     = 'email';

    public function sendCode(): void
    {
        $this->validate(['email' => 'required|email|exists:admins,email']);

        $code = rand(100000, 999999);
        Cache::put('fp_code_' . $this->email, $code, now()->addMinutes(15));

        Mail::raw("Your password reset code is: $code", function ($m) {
            $m->to($this->email)->subject('Password Reset Code');
        });

        session()->flash('fp_success', 'Reset code sent! Check your email.');
        $this->step = 'code';
    }

    public function verifyCode(): void
    {
        $this->validate(['enteredCode' => 'required|digits:6']);

        $cached = Cache::get('fp_code_' . $this->email);

        if (! $cached || (string) $cached !== $this->enteredCode) {
            $this->addError('enteredCode', 'Invalid or expired code.');
            return;
        }

        $this->step = 'reset';
    }

    public function resendCode(): void
    {
        $this->sendCode();
    }

    public function resetPassword(): void
    {
        $this->validate([
            'newPassword' => 'required|min:8|confirmed',
        ]);

        $admin = Admin::where('email', $this->email)->firstOrFail();
        $admin->update(['password' => Hash::make($this->newPassword)]);

        Cache::forget('fp_code_' . $this->email);

        $this->step = 'done';
    }

    public function render()
    {
        return view('livewire.admins.admin-forgot-password');
    }
}