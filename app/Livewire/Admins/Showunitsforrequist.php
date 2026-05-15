<?php

namespace App\Livewire\Admins;

use App\Models\blood_inventories;
use Livewire\Component;

class Showunitsforrequist extends Component
{
    public $Aplus,$Amin,$ABplus,$ABmin,$Oplus,$Omin,$Bplus,$Bmin;

    public function mount(){
          $this->Aplus = blood_inventories::where('blood_type', 'A+')->where('status','stored')->sum('qty_units');
          $this->Amin = blood_inventories::where('blood_type', 'A-')->where('status','stored')->sum('qty_units');
          $this->ABplus = blood_inventories::where('blood_type', 'AB+')->where('status','stored')->sum('qty_units');
          $this->ABmin = blood_inventories::where('blood_type', 'AB-')->where('status','stored')->sum('qty_units');
          $this->Bplus = blood_inventories::where('blood_type', 'B+')->where('status','stored')->sum('qty_units');
          $this->Bmin = blood_inventories::where('blood_type', 'B-')->where('status','stored')->sum('qty_units');
          $this->Oplus = blood_inventories::where('blood_type', 'O+')->where('status','stored')->sum('qty_units');
          $this->Omin = blood_inventories::where('blood_type', 'O-')->where('status','stored')->sum('qty_units');
    }
    public function render()
    {
        return view('livewire.admins.showunitsforrequist');
    }
}
