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
    public string $activeTab = 'password';

    public function mount()
    {
        $this->admin = Auth::guard('admin')->user();
        $this->editname  = $this->admin->name;
        $this->editemail = $this->admin->email;
        $this->editphone = $this->admin->phone_num;
        $this->edierole  = $this->admin->role;
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function changeImages()
    {
        $this->validate(['image' => 'required|image|max:2048']);
        $path = $this->image->store('profile_images', 'public');
        $this->admin->update(['img_path' => $path]);
        $this->image = null;
        $this->dispatch('close-modal', id: 'editImage');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.image_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    public function updateName()
    {
        $this->validate(['editname' => 'required|string|max:255']);
        $this->admin->update(['name' => $this->editname]);
        $this->dispatch('close-modal', id: 'editName');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.name_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    public function updateEmail()
    {
        $this->validate(['editemail' => 'required|email|unique:admins,email,' . $this->admin->id]);
        $this->admin->update(['email' => $this->editemail]);
        $this->dispatch('close-modal', id: 'editEmail');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.email_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    public function updatePhone()
    {
        $this->validate(['editphone' => 'required|string|max:20']);
        $this->admin->update(['phone_num' => $this->editphone]);
        $this->dispatch('close-modal', id: 'editPhone');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.phone_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    public function updateRole()
    {
        $this->validate(['edierole' => 'required|string']);
        $this->admin->update(['role' => $this->edierole]);
        $this->dispatch('close-modal', id: 'editRole');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.name_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    public function editPassword()
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword'     => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($this->currentPassword, $this->admin->password)) {
            $this->addError('currentPassword', __('word.current_password_is_incorrect'));
            $this->dispatch('alert', type: 'Error', title: __('word.currentpassword'), text: __('word.current_password_is_incorrect'), icon: 'error', postion: 'center', timer: 3000);
            return;
        }

        $this->admin->update(['password' => Hash::make($this->newPassword)]);
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.password_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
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