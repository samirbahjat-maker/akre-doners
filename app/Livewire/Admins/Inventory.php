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
    public string $selectedBloodType = 'all';

    private array $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    public function mount(): void
    {
        $this->handleExpired();
        $this->inventory = $this->getInventory();
    }

    private function getInventory()
    {
        return Blood_inventories::with(['admins', 'donation.user', 'movements'])
            ->where('status', '!=', 'disposed')
            ->when($this->query, fn($q) => $q->where(function ($q2) {
                $q2->whereHas('admins', fn($a) =>
                    $a->where('name', 'like', '%' . $this->query . '%')
                )
                ->orWhere('blood_type', 'like', '%' . $this->query . '%')
                ->orWhere('ex_date', 'like', '%' . $this->query . '%');
            }))
            ->when($this->selectedBloodType !== 'all',
                fn($q) => $q->where('blood_type', $this->selectedBloodType)
            )
            ->orderBy('ex_date', 'asc')
            ->get();
    }

    private function handleExpired(): void
    {
        $exbloods = Blood_inventories::whereDate('ex_date', '<=', now())
            ->where('status', '!=', 'disposed')
            ->get();

        foreach ($exbloods as $exblood) {
            Expired_untis::create([
                'inventory_id'        => $exblood->id,
                'movement_type'       => 'outgoing',
                'qty_units'           => -$exblood->qty_units,
                'related_entity_type' => 'Removed expired unit',
                'related_entity_id'   => $exblood->id,
                'performed_by'        => Auth::guard('admin')->user()->id,
                'performed_at'        => now(),
                'notes'               => 'Expired at ' . $exblood->ex_date . ' blood type ' . $exblood->blood_type,
            ]);

            $exblood->status = 'disposed';
            $exblood->save();
        }
    }

    public function setBloodType(string $type): void
    {
        $this->selectedBloodType = $type;
        $this->inventory = $this->getInventory();
    }

    public function updatedQuery(): void
    {
        $this->inventory = $this->getInventory();
    }

    public function deleteinv(int $id): void
    {
        try {
            $deletable = Blood_inventories::findOrFail($id);

            Inventory_movments::create([
                'inventory_id'        => $id,
                'movement_type'       => 'adjustment',
                'qty_units'           => -$deletable->qty_units,
                'related_entity_type' => 'Removed expired unit',
                'related_entity_id'   => $deletable->id,
                'performed_by'        => Auth::guard('admin')->user()->id,
                'performed_at'        => now(),
                'notes'               => 'Expired at ' . $deletable->ex_date . ' blood type ' . $deletable->blood_type,
            ]);

            $deletable->status = 'disposed';
            $deletable->save();

            $this->dispatch('alert',
                type: 'Success', title: __('word.success_3'),
                text: __('word.record_deleted_successfully'),
                icon: 'success', postion: 'center', timer: 3000
            );

            $this->inventory = $this->getInventory();

        } catch (\Exception $ex) {
            $this->dispatch('alert',
                type: 'error', title: __('word.error_3'),
                text: $ex->getMessage(),
                icon: 'error', postion: 'center', timer: 2000
            );
        }
    }

    public function render()
    {
        return view('livewire.admins.inventory', [
            'bloodTypes' => $this->bloodTypes,
        ]);
    }
}