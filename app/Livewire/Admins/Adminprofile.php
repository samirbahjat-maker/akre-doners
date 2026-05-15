<?php

namespace App\Livewire\Admins;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminProfile extends Component
{
    use WithFileUploads;

    public $admin;
    public $image;
    public $editname;
    public $editemail;
    public $editphone;
    public $edierole;
    public $currentPassword;
    public $newPassword;
    public $newPassword_confirmation;

    public function mount()
    {
        $this->admin = Auth::guard('admin')->user();
        $this->editname = $this->admin->name;
        $this->editemail = $this->admin->email;
        $this->editphone = $this->admin->phone_num;
        $this->edierole = $this->admin->role;
    }

    public function changeImages()
    {
        $this->validate([
            'image' => 'required|image|max:2048',
        ]);

        $path = $this->image->store('profile_images', 'public');
        $this->admin->update(['img_path' => $path]);

        $this->dispatch('close-modal', ['id' => 'editImage']);
        $this->dispatch(
            'alert',
            type: 'Success',
            title: 'Accepted!',
            text: 'Image Cahnged successfully!',
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        
    }


    public function updateName()
    {
        $this->validate(['editname' => 'required|string|max:255']);
        $this->admin->update(['name' => $this->editname]);
        $this->dispatch(
            'alert',
            type: 'Success',
            title: 'Accepted!',
            text: 'Name Cahnged successfully!',
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        $this->dispatch('close-modal', ['id' => 'editName']);
    }

    public function updateEmail()
    {
        $this->validate(['editemail' => 'required|email|unique:admins,email,' . $this->admin->id]);
        $this->admin->update(['email' => $this->editemail]);
        session()->flash('success', 'Email updated successfully.');
        $this->dispatch(
            'alert',
            type: 'Success',
            title: 'Accepted!',
            text: 'Email Cahnged successfully!',
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        $this->dispatch('close-modal', ['id' => 'editemail']);
    }

    public function updatePhone()
    {
        $this->validate(['editphone' => 'required|string|max:20']);
        $this->admin->update(['phone_num' => $this->editphone]);
        session()->flash('success', 'Phone number updated successfully.');
        $this->dispatch(
            'alert',
            type: 'Success',
            title: 'Accepted!',
            text: 'Phone Cahnged successfully!',
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        $this->dispatch('close-modal', ['id' => 'editphone']);
    }

    public function updateRole()
    {
        $this->validate(['edierole' => 'required|string']);
        $this->admin->update(['role' => $this->edierole]);
        session()->flash('success', 'Role updated successfully.');
    }

    public function editPassword()
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($this->currentPassword, $this->admin->password)) {
            $this->addError('currentPassword', 'Current password is incorrect.');
             $this->dispatch(
                        'alert',
                        type: 'Error',
                        title: 'currentPassword!',
                        text: 'Current password is incorrect.',
                        icon: 'error',
                        postion: 'center',
                        timer: 3000

                    );
        $this->dispatch('close-modal', ['id' => 'editPassword']);

            return;
        }

        $this->admin->update(['password' => Hash::make($this->newPassword)]);
        $this->dispatch(
                        'alert',
                        type: 'Success',
                        title: 'Accepted!',
                        text: 'Password Cahnged successfully!',
                        icon: 'success',
                        postion: 'center',
                        timer: 3000

                    );
    }

    public function deleteAccount()
    {
        $this->admin->delete();
        Auth::guard('admin')->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/admins/login');
    }

    public function render()
    {
        return view('livewire.admins.adminprofile', [
            'admin' => $this->admin,
        ]);
    }
}
