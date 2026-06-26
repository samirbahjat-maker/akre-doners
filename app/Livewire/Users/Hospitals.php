<?php

namespace App\Livewire\Users;

use App\Models\Hospital;
use Livewire\Component;
use Livewire\WithPagination;

class Hospitals extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $hospitals = Hospital::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%')
                                              ->orWhere('location', 'like', '%' . $this->search . '%'))
            ->paginate(9);

        return view('livewire.users.hospitals', compact('hospitals'));
    }
}