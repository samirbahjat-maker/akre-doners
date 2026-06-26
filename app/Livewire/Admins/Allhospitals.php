<?php

namespace App\Livewire\Admins;

use App\Models\Hospital;
use Livewire\Component;

class Allhospitals extends Component
{
    public $hospitals = [];

    // Edit modal state
    public $editId = null;
    public $editName = '';
    public $editLocation = '';
    public $editMapEmbed = '';

    public function mount()
    {
        $this->hospitals = Hospital::all();
        
    }

    public function edit(int $id)
    {
        $hospital = Hospital::findOrFail($id);
        $this->editId       = $hospital->id;
        $this->editName     = $hospital->name;
        $this->editLocation = $hospital->location;
        $this->editMapEmbed = $hospital->map_embed ?? '';

        $this->dispatch('open-edit-modal');
    }

    public function update()
    {
        $this->validate([
            'editName'     => 'required|string|max:255',
            'editLocation' => 'required|string|max:255',
            'editMapEmbed' => 'nullable|string',
        ]);

        Hospital::findOrFail($this->editId)->update([
            'name'      => $this->editName,
            'location'  => $this->editLocation,
            'map_embed' => $this->editMapEmbed,
        ]);

        $this->hospitals = Hospital::all();
        $this->resetEdit();
        $this->dispatch('close-edit-modal');
    }

    public function delete(int $id)
    {
        Hospital::findOrFail($id)->delete();
        $this->hospitals = Hospital::all();
    }

    private function resetEdit()
    {
        $this->editId       = null;
        $this->editName     = '';
        $this->editLocation = '';
        $this->editMapEmbed = '';
    }
    public function removeMapEmbed()
    {
        $this->editMapEmbed = null;
    }
   

    public function render()
    {
        return view('livewire.admins.allhospitals');
    }
}
