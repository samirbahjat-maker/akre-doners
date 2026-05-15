<?php

namespace App\Livewire\Admins;

use App\Models\Recipient;
use Livewire\Component;

class Recipientsmovments extends Component
{

    public $allmove, $query, $fromdate, $todate;
    public function mount()
    {
        $this->allmove = Recipient::with('admin')->get();
    }

    public function updatedFromdate()
    {
        $this->allmove = Recipient::with('admin')
            ->where('request_date', '>=', $this->fromdate)
            ->get();
    }
    public function updatedTodate()
    {
        $this->allmove = Recipient::with('admin')
            ->whereBetween('request_date', [[
                $this->fromdate,
                \Carbon\Carbon::parse($this->todate)->endOfDay()
            ]])
            ->orWhere('request_date',$this->fromdate,'=',$this->todate)
            ->get();
    }
    public function resetdate()
    {
        $this->reset(['fromdate','todate']);

        $this->allmove = Recipient::with('admin')->get();
    }

    public function updatedQuery()
    {
        $this->allmove = Recipient::with('admin')->where('name', 'like', '%' . $this->query . '%')
            ->orWhere('status', $this->query)
            ->orWhere('blood_type', $this->query)
            ->orWhere('qty_units_needed', $this->query)
            ->orwhere('hospital', 'like', '%' . $this->query . '%')
            ->get();
    }
    public function render()
    {
        return view('livewire.admins.recipientsmovments');
    }
}
