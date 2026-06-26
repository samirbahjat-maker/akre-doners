<?php

namespace App\Livewire\Admins;

use App\Models\admin;
use Livewire\Component;

use Illuminate\Support\Facades\Hash;
use Livewire\Volt\Compilers\Mount;
use Livewire\WithFileUploads;

class Addnewadmin extends Component
{
     use WithFileUploads;

    public $name = '', $email = '', $phone, $password, $password_confirmation;
    public $agree = false,  $image, $admin_for = [], $admintype, $blood_type, $birthday, $adminchosed = false, $districtchosed = false;

    public function mount(){
        $this->admin_for = admin::getEnumns('Admin_for');
    }
    public function updatedAdmintype()
    {
        $this->adminchosed = true;
    }
    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|unique:users,phone_num|min:11',
        'password' => 'required|min:6|confirmed',
        'birthday'   => 'required|date|before:today',
        'admin_for' => 'required',
        'agree' => 'accepted',
        'image' => 'nullable|image|max:10000'
    ];
    public function register()
    {
        try {
            $this->validate();

            $imagePath = null;
            if ($this->image) {
                // Store uploaded image
                $imagePath = $this->image->store('profile_images', 'public');
            } else {
                // ✅ Default image path if none uploaded
                $imagePath = 'profile_images/duserimage.jpg';
            }
            Admin::create([
                'name'        => $this->name,
                'phone_num'   => $this->phone,
                'email'       => $this->email,
                'password' => Hash::make($this->password),
                'birthday'    => $this->birthday,
                'role' => $this->admintype,
                'img_path'    => $imagePath,
            ]);

            $this->dispatch(
                    'alert',
                    type: 'Success',
                    title: __('word.success_2'),
                    text: __('word.user_registered_successfully'),
                    icon: 'success',
                    postion: 'center',
                    timer: 3000
                );
            
            
        } catch (\Exception $e) {
            $this->dispatch(
                    'alert',
                    type: 'Error',
                    title: __('word.error_2'),
                    text: __('word.registration_failed') . ' ' . $e->getMessage(),
                    icon: 'error',
                    postion: 'center',
                    timer: 3000
                );
        }
    }

    public function render()
    {
        return view('livewire.admins.addnewadmin');
    }
}
