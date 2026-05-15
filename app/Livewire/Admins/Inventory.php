<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use App\Models\Expired_untis;
use App\Models\Inventory_movments;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Inventory extends Component
{
    public $inventory, $query;
    public function mount()
    {
        $this->inventory = Blood_inventories::with(['admins', 'donation'])
            ->orderBy('ex_date', 'asc')
            ->where('status', '!=', 'disposed')
            ->get();

        $exbloods = Blood_inventories::whereDate('ex_date', '<=', now())
            ->where('status', '!=', 'disposed')
            ->get();
            
        foreach ($exbloods as $exblood) {
            Expired_untis::create([
                'inventory_id' => $exblood->id,
                'movement_type' => 'outgoing',
                'qty_units' => -$exblood->qty_units,
                'related_entity_type' => "Removed expired unit",
                'related_entity_id' => $exblood->id,
                'performed_by' => Auth::guard('admin')->user()->id,
                'performed_at' => now(),
                'notes' => 'Expired at ' . $exblood->ex_date . ' blood type ' . $exblood->blood_type,
            ]);

            $exblood->status = 'disposed';
            $exblood->save();
        }
    }

    public function updatedQuery()
    {
        $this->inventory = Blood_inventories::whereHas('admins', function ($q) {
            $q->where('name', 'like', '%' . $this->query . '%')
                ->orWhere('phone_num', 'like', '%' . $this->query . '%');
        })->orWhere('ex_date', $this->query)
            ->orWhere('blood_type', 'like', '%' . $this->query . '%')
            ->with('donation')
            ->get();
    }
    public function deleteinv($id)
    {
        try {
            $deletable = blood_inventories::findOrFail($id);
            Inventory_movments::create([
                'inventory_id' => $id,
                'movement_type' => 'adjustment',
                'qty_units' =>  -$deletable->qty_units,
                'related_entity_type' => "Removed expired unit",
                'related_entity_id' => $deletable->id,
                'performed_by' => Auth::guard('admin')->user()->id,
                'performed_at' => now(),
                'notes' => 'Expaired at ' . $deletable->ex_date  . '  blood type'  . $deletable->blood_type,

            ]);
            $deletable->status  = 'disposed ';
            $deletable->save();


            $this->dispatch(
                'alert',
                type: 'Success',
                title: 'Success!',
                text: 'Record Deleted successfully!',
                icon: 'success',
                postion: 'center',
                timer: 3000

            );
            $this->inventory = blood_inventories::with('admins')->with('donation')->get();
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'error',
                title: 'error!',
                text: $ex->getMessage(),
                icon: 'error',
                postion: 'center',
                timer: 2000

            );
        }
    }
    public function render()
    {
        return view('livewire.admins.inventory');
    }
}
