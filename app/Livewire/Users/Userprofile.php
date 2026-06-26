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
    public $image;

    // ── Edit fields ───────────────────────────────────────────────────────
    public $editname;
    public $editemail;
    public $editphone;
    public $editbloodtype;

    // ── Password fields ───────────────────────────────────────────────────
    public $currentPassword;
    public $newPassword;
    public $newPassword_confirmation;

    // ── UI state ──────────────────────────────────────────────────────────
    public string $activeTab = 'password';
    public $isReady    = false;
    public $bloodtypes = [];

    // ── Donation / rank ───────────────────────────────────────────────────
    public $isTopDonor    = false;
    public $userRank      = null;
    public $donation      = null;
    public $lastdonation  = null;
    public $donationcount = 0;
    public $nextdonation  = null;
    public $daysleft      = null;

    // ─────────────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->user = Auth::user();

        $this->editname      = $this->user->name;
        $this->editemail     = $this->user->email;
        $this->editphone     = $this->user->phone_num;
        $this->editbloodtype = $this->user->blood_type;
        $this->bloodtypes    = User::getEnums('blood_type');
        $this->isReady       = (bool) $this->user->is_ready;

        // ── Latest donation ───────────────────────────────────────────────
        $this->donation = donation::where('user_id', $this->user->id)->latest()->first();

        $this->lastdonation = $this->donation?->donation_date
            ? Carbon::parse($this->donation->donation_date)->translatedFormat('F j, Y')
            : null;

        // ── Donation count ────────────────────────────────────────────────
        $this->donationcount = blood_inventories::query()
            ->join('donations', 'blood_inventories.donation_id', '=', 'donations.id')
            ->where('donations.user_id', $this->user->id)
            ->count();

        // ── Rank ──────────────────────────────────────────────────────────
        $allDonors = blood_inventories::query()
            ->join('donations', 'blood_inventories.donation_id', '=', 'donations.id')
            ->selectRaw('donations.user_id, COUNT(*) as total')
            ->groupBy('donations.user_id')
            ->orderByDesc('total')
            ->get();

        $rank             = $allDonors->search(fn($d) => (int) $d->user_id === (int) $this->user->id);
        $this->userRank   = $rank !== false ? $rank + 1 : null;
        $this->isTopDonor = $this->userRank !== null && $this->userRank <= 10;

        // ── Next donation eligibility ─────────────────────────────────────
        if ($this->donation) {
            $next = Carbon::parse($this->donation->donation_date)->addDays(90);
            $diff = (int) Carbon::now()->diffInDays($next, false);

            if ($diff <= 0) {
                $this->daysleft     = null;
                $this->nextdonation = null;
            } else {
                $this->daysleft     = $diff;
                $this->nextdonation = $next;
            }
        }
    }

    // ── Tabs ──────────────────────────────────────────────────────────────
    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    // ── Emergency ready toggle ────────────────────────────────────────────
    public function setReady(bool $value): void
    {
        $this->isReady = $value;
        $this->user->update(['is_ready' => $this->isReady]);
        $this->user = $this->user->fresh();
    }

    // ── Change image ──────────────────────────────────────────────────────
    public function changeImages(): void
    {
        $this->validate(['image' => 'required|image|max:2048']);

        $path        = $this->image->store('profile_images', 'public');
        $this->user->update(['img_path' => $path]);
        $this->user  = $this->user->fresh();
        $this->image = null;

        $this->dispatch('close-modal', id: 'editImage');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.image_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    // ── Update name ───────────────────────────────────────────────────────
    public function updateName(): void
    {
        $this->validate(['editname' => 'required|string|max:255']);
        $this->user->update(['name' => $this->editname]);
        $this->user = $this->user->fresh();

        $this->dispatch('close-modal', id: 'editName');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.name_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    // ── Update email ──────────────────────────────────────────────────────
    public function updateEmail(): void
    {
        $this->validate(['editemail' => 'required|email|unique:users,email,' . $this->user->id]);
        $this->user->update(['email' => $this->editemail]);
        $this->user = $this->user->fresh();

        $this->dispatch('close-modal', id: 'editEmail');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.email_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    // ── Update phone ──────────────────────────────────────────────────────
    public function updatePhone(): void
    {
        $this->validate(['editphone' => 'required|string|max:20']);
        $this->user->update(['phone_num' => $this->editphone]);
        $this->user = $this->user->fresh();

        $this->dispatch('close-modal', id: 'editPhone');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.phone_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    // ── Update blood type ─────────────────────────────────────────────────
    public function updateBloodtype(): void
    {
        $this->validate(['editbloodtype' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-']);
        $this->user->update(['blood_type' => $this->editbloodtype]);
        $this->user = $this->user->fresh();

        $this->dispatch('close-modal', id: 'editBloodtype');
        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.blood_type_changed_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    // ── Change password ───────────────────────────────────────────────────
    public function editPassword(): void
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword'     => 'required|min:8|confirmed',
        ]);

        // Always re-fetch from DB — never trust serialized $this->user for auth checks
        $user = User::find(Auth::id());

        if (!Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', __('word.current_password_is_incorrect'));
            $this->dispatch('alert', type: 'Error', title: __('word.currentpassword'), text: __('word.current_password_is_incorrect'), icon: 'error', postion: 'center', timer: 3000);
            return;
        }

        User::where('id', $user->id)->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->user = User::find($user->id);
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);

        $this->dispatch('alert', type: 'Success', title: __('word.accepted_2'), text: __('word.password_cahnged_successfully'), icon: 'success', postion: 'center', timer: 3000);
    }

    // ── Delete account ────────────────────────────────────────────────────
    public function deleteAccount()
    {
        $user = Auth::user();
        Auth::logout();
        $user->delete();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    }

    public function render()
    {
        return view('livewire.users.userprofile', [
            'user' => $this->user,
        ]);
    }
}