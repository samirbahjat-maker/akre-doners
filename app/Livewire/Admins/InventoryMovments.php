<?php

namespace App\Livewire\Admins;

use App\Models\Expired_untis;
use App\Models\Inventory_movments;
use Livewire\Component;

class InventoryMovments extends Component
{
    public $moves, $query, $fromdate, $todate, $exdata;
    public function mount()
    {
        $this->moves = Inventory_movments::with(['admins'])
            ->orderBy('performed_at', 'desc')
            ->get();
        $this->exdata = Expired_untis::with(['admins'])->get();
    }
    public function updatedQuery()
    {
        $this->moves = Inventory_movments::whereHas('admins', function ($q) {
            $q->where('name', 'like', '%' . $this->query . '%')
                ->orWhere('phone_num', 'like', '%' . $this->query . '%');
        })->orWhere('movement_type', $this->query)
            ->orWhere('related_entity_type', 'like', '%' . $this->query . '%')
            ->orWhere('inventory_id', 'like', '%' . $this->query . '%')
            ->get();
    }

    public function updatedFromdate()
    {
        $this->moves = Inventory_movments::with('admins')
            ->where('performed_at', '>=', $this->fromdate)
            ->get();
    }
    public function updatedTodate()
    {
        $this->moves = Inventory_movments::with('admins')
            ->whereBetween('performed_at', [
                $this->fromdate,
                \Carbon\Carbon::parse($this->todate)->endOfDay()
            ])
            ->orWhere('performed_at', $this->fromdate, '=', $this->todate)
            ->get();
    }
    public function resetdate()
    {
        $this->reset(['fromdate', 'todate']);

        $this->moves = Inventory_movments::with('admins')->get();
    }
    public function render()
    {
        return view('livewire.admins.inventory-movments');
    }
}
