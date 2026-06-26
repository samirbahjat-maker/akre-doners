<?php

namespace App\Livewire\Admins;

use App\Models\Banned;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Usersrecord extends Component
{
    public $users = [], $perPage = 8, $reason, $query = '', $statu;

    public function mount()
    {
        $this->users = User::latest()->where('status', 'active')
            ->take($this->perPage)
            ->get();
    }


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
        $this->users = User::latest()
            ->where('status', 'active')
            ->take($this->perPage)
            ->get();
    }
    public function ban($id)
    {
        $willban = User::findOrFail($id);
        $willban->status = 'suspended';
        $willban->save();
        Banned::create([
            'user_id' => $id,
            'reason' => $this->reason,
            'banned_by' => Auth::guard('admin')->user()->id,
            'banned_at' => now(),

        ]);
        $this->dispatch(
            'alert',
            type: 'Success',
            title: __('word.success_3'),
            text: __('word.user_banned_successfully'),
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        $this->users = User::latest()
            ->take($this->perPage)
            ->get();
            $this->dispatch('reloadPage');
    }

    public function render()
    {
        return view('livewire.admins.usersrecord');
    }
}
