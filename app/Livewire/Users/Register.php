<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Livewire\Component;

class Register extends Component
{
    use WithFileUploads;

    public $name = '', $email = '', $phone , $password , $password_confirmation ;
    public $agree = false, $image, $city, $district, $blood_type, $birthday, $citychosed = false,$districtchosed = false;
    public $bloodTypes = [], $Citis = [], $districts = [];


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
    //updates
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
    public function updated($name)
{
    $this->validateOnly($name);
}

    //end updates



    public function mount()
    {

        $this->bloodTypes = User::getEnums('blood_type');
        $this->Citis = User::getEnums('Cities');
    }

    public function register()
    {
        try {
            $this->validate();

            $imagePath = null;
            if ($this->image) {
                $imagePath = $this->image->store('profile_images', 'public');
            }else{
                $imagePath = 'profile_images/duserimage.jpg';
            }
            User::create([
                'name'        => $this->name,
                'phone_num'   => $this->phone,
                'email'       => $this->email,
                'blood_type'  => $this->blood_type,
                'status'      => "inactive",
                'password' => Hash::make($this->password),
                'birthday'    => $this->birthday,
                'location'    => $this->city . ', ' . $this->district,
                'is_ready'    => false,
                'img_path'    => $imagePath,
            ]);

            // ✅ Success message
            session()->flash('success', __('word.user_registered_successfully'));
            return redirect()->route('userlogin');
        } catch (\Exception $e) {
            // ✅ Error message
            session()->flash('error', 'Registration failed: ' . $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.users.register');
    }
}
