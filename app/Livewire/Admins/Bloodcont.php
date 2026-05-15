<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use Livewire\Component;

class Bloodcont extends Component
{
    public $Aplus, $Amin,$Bplus,$Bmin,$ABplus,$ABmin,$Oplus,$Omin ,$total;
    public function mount()
    {
        $this->Aplus = Blood_inventories::where('blood_type', '=', 'A+')->count();
        $this->Amin = Blood_inventories::where('blood_type', '=', 'A-')->count();
        $this->Bmin = Blood_inventories::where('blood_type', '=', 'B-')->count();
        $this->Bplus = Blood_inventories::where('blood_type', '=', 'B+')->count();
        $this->Oplus = Blood_inventories::where('blood_type', '=', 'O+')->count();
        $this->Omin = Blood_inventories::where('blood_type', '=', 'O-')->count();
        $this->ABplus = Blood_inventories::where('blood_type', '=', 'AB+')->count();
        $this->ABmin = Blood_inventories::where('blood_type', '=', 'AB-')->count();
        //total count
        $this->total +=
        $this->ABmin + $this->ABplus + $this->Omin + $this->Oplus + 
        $this->Bplus + $this->Bmin + $this->Amin +$this->Aplus;
        //end total count
    }
    public function render()
    {
        return view('livewire.admins.bloodcont');
    }
}
