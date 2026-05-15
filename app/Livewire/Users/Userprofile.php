<?php

namespace App\Livewire\Users;

use App\Models\blood_inventories;
use App\Models\donation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class Userprofile extends Component
{
    use WithFileUploads;
    public $user;

    public $name, $editname, $editemail, $editphone, $editbloodtype;
    public $password, $newPassword, $newPassword_confirmation, $currentPassword, $image;
    public $canEdit = false, $bloodtypes = [];
    public $isTopDonor = false;
    public $userRank = null;
    public $donation, $lastdonation, $donationtimes = [], $donationcount = 0, $nextdonation, $daysleft = 0;
    public function mount()
    {
        $this->user = Auth::user();
        $this->editname = $this->user->name;
        $this->editemail = $this->user->email;
        $this->editphone = $this->user->phone_num;
        $this->bloodtypes = User::getEnums('blood_type');
        $this->donation = donation::where('user_id', $this->user->id)
            ->latest()
            ->first();
        if ($this->donation && $this->donation->donation_date) {
            $this->lastdonation = Carbon::parse($this->donation->donation_date)->format('F j,Y');
        } else {
            $this->lastdonation = 'No donation found';
        }

        // Top 10 donors check
        $topDonors = donation::selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('user_id')
            ->toArray();

        $allDonors = donation::selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();

        // Top donors check — use blood_inventories to stay consistent with donationcount
        $allDonors = blood_inventories::query()
            ->join('donations', 'blood_inventories.donation_id', '=', 'donations.id')
            ->selectRaw('donations.user_id, COUNT(*) as total')
            ->groupBy('donations.user_id')
            ->orderByDesc('total')
            ->get();

        // Find this user's rank (1-based)
        $rank = $allDonors->search(fn($d) => (int)$d->user_id === (int)$this->user->id);
        $this->userRank = $rank !== false ? $rank + 1 : null;
        $this->isTopDonor = $this->userRank !== null && $this->userRank <= 10;
        $this->donationcount = blood_inventories::query()
            ->join('donations', 'blood_inventories.donation_id', '=', 'donations.id')
            ->where('donations.user_id', $this->user->id)
            ->count();
        if ($this->donation) {
            $this->nextdonation = Carbon::parse($this->donation->donation_date)->addDays(90);

            $diff = (int) Carbon::now()->diffInDays($this->nextdonation, false);

            if ($diff <= 0) {
                // Already eligible — no countdown needed
                $this->daysleft     = null;
                $this->nextdonation = null;
            } else {
                $this->daysleft = $diff;
            }
        } else {
            $this->nextdonation = null;
            $this->daysleft     = null;
        }
    }

    public $activeTab = 'edit';
    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }
    public function changeimage()
    {
        $this->validate([
            'image' => 'image|max:2048', // optional: restrict size
        ]);

        if ($this->image) {
            $filename = time() . '_' . preg_replace('/\s+/', '_', $this->image->getClientOriginalName());
            $path = $this->image->storeAs('profile_images', $filename, 'public'); // uploads disk = public/uploads
            $this->admin->update(['img_paths' =>  $filename]);
            session()->flash('success', 'Profile image updated.');
        }
    }
    public function verifyPassword()
    {
        $user = Auth::user();

        if (!Hash::check($this->password, $user->password)) {
            $this->addError('password', 'Incorrect password.');
            return;
        }

        $this->canEdit = true;
        $this->password = '';
        $this->dispatch('close-modal', id: 'verifyModal');
    }
    public function ediesave()
    {
        $this->validate([
            'editname' => 'required|string|max:255',
            'editemail' => 'required|email|unique:users,email,' . $this->user->id,
            'editbloodtype' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'editphone' => 'required|string|max:20',

        ]);

        $this->user->update([
            'name' => $this->editname,
            'email' => $this->editemail,
            'phone_num' => $this->editphone,
            'blood_type' => $this->editbloodtype,

        ]);

        session()->flash('success', 'Profile updated successfully.');
        $this->activeTab = 'edit';
    }
    public function editPassword()
    {
        $this->validate([

            'newPassword' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($this->currentPassword, $this->user->password)) {
            $this->addError('currentPassword', 'Current password is incorrect.');
            return;
        }

        $this->user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        session()->flash('success', 'Password updated successfully.');

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->newPassword_confirmation = '';
        $this->activeTab = 'password';
    }
    public function deleteAccount()
    {
        $user = Auth::user();
        Auth::user()->logout();
        $user->delete();
        return redirect('/goodbye');
    }

    public function render()
    {
        return view('livewire.users.userprofile');
    }
}
