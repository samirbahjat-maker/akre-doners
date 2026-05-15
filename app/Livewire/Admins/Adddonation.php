<?php

namespace App\Livewire\Admins;

use App\Models\Donation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Blood_inventories;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Livewire\Component;

class Adddonation extends Component
{
    use WithFileUploads;

    public $name = '', $email = '', $phone, $password, $password_confirmation;
    public $agree = false, $image, $city, $district, $blood_type, $birthday, $citychosed = false, $districtchosed = false;
    public $bloodTypes = [], $Citis = [], $statuesoptions = [], $districts = [], $users = [];

    public $stickerUrl = null;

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

    public $perPage = 8, $query = '';

    public function updatedQuery()
    {
        $this->users = User::where('name', 'like', '%' . $this->query . '%')
            ->orWhere('phone_num', 'like', '%' . $this->query . '%')
            ->orWhere('blood_type', 'like', '%' . $this->query . '%')
            ->where('status', 'active')
            ->take(8)
            ->get();
    }


    public function loadMore()
    {
        $this->perPage += 8;
        $this->users = User::latest()->take($this->perPage)
            ->where('status', 'active')
            ->get();
    }

    public function mount()
    {

        $this->bloodTypes = User::getEnums('blood_type');
        $this->statuesoptions = donation::getEnumns('STATUES');
        $this->Citis = User::getEnums('Cities');
        $this->users = User::latest()->take($this->perPage)
            ->where('status', 'active')
            ->get();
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

    // add dnonations  

    public $qty, $selectedbloodtype, $notes, $status;
    public function adddonation($userId)
    {   
        try {
            $this->validate([
                'qty' => 'required|numeric|min:0.01',
                'selectedbloodtype' => 'required|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
                'notes' => 'nullable|string|max:255',
                'status' => 'required|in:collected,testing,rejected,stored'
            ]);
            $user = User::find($userId);
            
            
            $d =donation::create([
                'user_id' => $user->id,
                'donation_date' => now(),
                'blood_type' => $this->selectedbloodtype ?? $user->blood_type,
                'qty_units' => $this->qty,
                'notes' => $this->notes,
                'status' => $this->status,
            ]);
            $this->stickerUrl = $this->generateSticker($d, null);

            session()->flash('message', 'Donation added successfully!');
             $this->reset(['qty','selectedbloodtype','notes','status']);
        } catch (\Exception $e) {
           dd($e->getMessage());
        }
         
    }
     private function generateSticker(Donation $donation, ?Blood_inventories $inventory = null): string
    {
        $dir = storage_path('app/public/stickers');
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $filename = "sticker_{$donation->id}_" . now()->format('Ymd_His') . ".pdf";
        $path     = $dir . '/' . $filename;

        $statusColors = [
            'collected' => '#27AE60',
            'testing'   => '#F39C12',
            'rejected'  => '#C0392B',
            'stored'    => '#2980B9',
        ];

        $data = [
            'donation'     => $donation,
            'inventory'    => $inventory,
            'statusColor'  => $statusColors[$donation->status] ?? '#95A5A6',
            'exDate'       => $inventory ? Carbon::parse($inventory->ex_date)->format('Y-m-d') : 'N/A',
            'donationDate' => Carbon::parse($donation->donation_date)->format('Y-m-d'),
            'serial'       => 'SN-' . str_pad($donation->id, 5, '0', STR_PAD_LEFT)
                . '-' . now()->format('Ymd'),
        ];

        $pdf = Pdf::loadView('stickers.donation-sticker', $data)
            ->setPaper([0, 0, 226.77, 141.73], 'portrait'); // 80×50 mm

        file_put_contents($path, $pdf->output());

        return asset('storage/stickers/' . $filename);
    }

    public function render()
    {
        return view('livewire.admins.adddonation');
    }
}
