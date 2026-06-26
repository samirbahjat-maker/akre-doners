<?php

namespace App\Livewire\Admins;

use App\Models\Hospital;
use Livewire\Component;

class Hospitals extends Component
{
    public string $name = '';
    public string $location = '';
    public string $map_embed = '';

   

    protected array $rules = [
        'name'      => 'required|string|min:3|max:255',
        'location'  => 'required|string|min:3|max:255',
        'map_embed' => 'nullable|string',
    ];

    public function save()
    {
        $this->validate();

        Hospital::create([
            'name'      => $this->name,
            'location'  => $this->location,
            'map_embed' => $this->map_embed,
        ]);

        $this->reset(['name', 'location', 'map_embed']);
       
    }

    
    public function render()
    {
        return view('livewire.admins.hospitals');
    }
}
