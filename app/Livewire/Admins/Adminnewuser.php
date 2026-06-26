<?php

namespace App\Livewire\Admins;

use App\Models\Donation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class Adminnewuser extends Component
{
    use WithFileUploads;

    public $name = '', $email = '', $phone, $password, $password_confirmation;
    public $agree = false, $image, $city, $district, $blood_type, $birthday;
    public $citychosed = false, $districtchosed = false;
    public $bloodTypes = [], $Citis = [], $statuesoptions = [], $districts = [], $users = [];

    // ── After registration ────────────────────────────
    public ?int   $newUserId  = null;
    public ?string $reportUrl = null;

    public function mount(): void
    {
        $this->bloodTypes    = User::getEnums('blood_type');
        $this->statuesoptions = Donation::getEnumns('STATUES');
        $this->Citis         = User::getEnums('Cities');
    }

    protected $rules = [
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|unique:users,email',
        'phone'      => 'required|string|unique:users,phone_num|min:11',
        'password'   => 'required|min:6|confirmed',
        'agree'      => 'accepted',
        'city'       => 'required',
        'district'   => 'required',
        'blood_type' => 'required',
        'birthday'   => 'required|date|before:today',
        'image'      => 'nullable|image|max:10000',
    ];

    public function updatedCity($value): void
    {
        $this->citychosed  = true;
        $this->district    = null;
        $this->districts   = User::getEnums($value . '_d');
    }

    public function updatedDistrict(): void
    {
        $this->districtchosed = true;
    }

    public function register(): void
    {
        try {
            $this->validate();

            $imagePath = null;
            if ($this->image) {
                $imagePath = $this->image->store('profile_images', 'public');
            }else{
                $imagePath = 'profile_images/duserimage.jpg';
            }

            $user = User::create([
                'name'      => $this->name,
                'phone_num' => $this->phone,
                'email'     => $this->email,
                'blood_type'=> $this->blood_type,
                'status'    => 'active',
                'password'  => Hash::make($this->password),
                'birthday'  => $this->birthday,
                'location'  => $this->city . ', ' . $this->district,
                'is_ready'  => false,
                'img_path'  => $imagePath,
            ]);

            // ── Generate user report PDF ──────────────
            $this->reportUrl = $this->generateReport($user, $this->password);
            $this->newUserId = $user->id;

            session()->flash('success', __('word.user_registered_successfully'));

            // Auto-trigger print via JS event
            $this->dispatch('report-ready', url: $this->reportUrl);

        } catch (\Exception $e) {
            session()->flash('error', 'Registration failed: ' . $e->getMessage());
        }
    }

    // ── Generate user info report PDF ─────────────────
    private function generateReport(User $user, string $plainPassword = ''): string
    {
        $dir = storage_path('app/public/reports');
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $filename = "user_report_{$user->id}_" . now()->format('Ymd_His') . ".pdf";
        $path     = $dir . '/' . $filename;
        $adminname = Auth::guard('admin')->user()->name;

        $pdf = Pdf::loadView('reports.user-report', [
            'user'       => $user,
            'createdAt'  => now()->format('Y-m-d H:i'),
            'bloodType'  => $user->blood_type,
            'location'   => $user->location,
            'plainPassword' => $plainPassword,
            'adminname' => $adminname,
        ])->setPaper('a4', 'portrait');

        file_put_contents($path, $pdf->output());

        return asset('storage/reports/' . $filename);
    }

    public function render()
    {
        return view('livewire.admins.adminnewuser');
    }
}