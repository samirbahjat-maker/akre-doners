<?php

namespace App\Livewire\Admins;

use App\Models\Expired_untis;
use Livewire\Component;

class Expaireunits extends Component
{
    public $expaires=[],$query;

    public function mount(){
        $this->expaires= Expired_untis::all();
    }
    public function render()
    {
        return view('livewire.admins.expaireunits');
    }
}
