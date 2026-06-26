<?php

namespace App\Livewire\Admins;

use App\Models\User;
use Livewire\Component;

class Isradyusers extends Component
{
    public $search = '';
    public $filterBlood = '';
    public $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    public $perPage = 12;

    public function updatingSearch()   { $this->perPage = 12; }
    public function updatingFilterBlood() { $this->perPage = 12; }

    public function loadMore()
    {
        $this->perPage += 12;
    }

    public function render()
    {
        $users = User::where('is_ready', true)
            ->when($this->search, fn($q) => $q->where('name', 'like', '%'.$this->search.'%')
                                              ->orWhere('phone_num', 'like', '%'.$this->search.'%'))
            ->when($this->filterBlood, fn($q) => $q->where('blood_type', $this->filterBlood))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admins.isradyusers', [
            'users'   => $users,
            'hasMore' => $users->hasMorePages(),
        ]);
    }
}