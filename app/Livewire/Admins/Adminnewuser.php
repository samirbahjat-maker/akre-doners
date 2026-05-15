<?php

namespace App\Livewire\Admins;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
class Adminnewuser extends Component
{
    use WithFileUploads;
    public $name = '', $email = '', $phone, $password, $password_confirmation;
     public $agree = false, $image, $city, $district, $blood_type, $birthday, $citychosed = false, $districtchosed = false;
    public $bloodTypes = [], $Citis = [], $statuesoptions = [], $districts = [], $users = [];

    public function mount(){
        $this->bloodTypes = User::getEnums('blood_type');
        $this->statuesoptions = Donation::getEnumns('STATUES');
        $this->Citis = User::getEnums('Cities');
    }
      protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|unique:users,phone_num|min:11',
        'password' => 'required|min:6|confirmed',
        'agree' => 'accepted',
        'city' => 'required',
        'district' => 'required',
        'blood_type' => 'required',
        'birthday'   => 'required|date|before:today',
        'image' => 'nullable|image|max:10000'
    ];
     public function updatedCity($value)
    {
        $this->citychosed = true;
        $this->district = null;
        $this->districts = User::getEnums($value . '_d');
    }
    public function updatedDistrict($value)
    {
        $this->districtchosed = true;
    }
    public function register()
    {
        try {
            $this->validate();

            $imagePath = null;
            if ($this->image) {
                $imagePath = $this->image->store('profile_images', 'public');
            }
            User::create([
                'name'        => $this->name,
                'phone_num'   => $this->phone,
                'email'       => $this->email,
                'blood_type'  => $this->blood_type,
                'status'      => "active",
                'password' => Hash::make($this->password),
                'birthday'    => $this->birthday,
                'location'    => $this->city . ', ' . $this->district,
                'is_ready'    => false,
                'img_path'    => $imagePath,
            ]);

            // ✅ Success message
            session()->flash('success', 'User registered successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            // ✅ Error message
            session()->flash('error', 'Registration failed: ' . $e->getMessage());
        }
    }
    public function render()
    {
        return view('livewire.admins.adminnewuser');
    }
}
