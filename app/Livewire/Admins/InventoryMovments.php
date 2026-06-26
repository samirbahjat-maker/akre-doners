<?php

namespace App\Livewire\Admins;

use App\Models\Expired_untis;
use App\Models\Inventory_movments;
use Livewire\Component;

class InventoryMovments extends Component
{
    public $query = '', $fromdate = '', $todate = '';
    public string $activeTab       = 'incoming';
    public string $selectedBloodType = 'all';
    public int    $incomingCount   = 0;
    public int    $outgoingCount   = 0;
    public int    $expiredCount    = 0;

    private array $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    public function setBloodType(string $type): void
    {
        $this->selectedBloodType = $type;
    }

    public function resetdate(): void
    {
        $this->reset(['fromdate', 'todate']);
    }

    public function deletemove(int $id): void
    {
        if ($this->activeTab === 'expired') {
            Expired_untis::findOrFail($id)->delete();
        } else {
            Inventory_movments::findOrFail($id)->delete();
        }
    }

    public function render()
    {
        $base = Inventory_movments::with(['admins', 'inventory'])
            ->when($this->query, fn($q) => $q->where(function ($q2) {
                $q2->where('movement_type', 'like', '%' . $this->query . '%')
                    ->orWhere('related_entity_type', 'like', '%' . $this->query . '%')
                    ->orWhere('inventory_id', 'like', '%' . $this->query . '%')
                    ->orWhere('notes', 'like', '%' . $this->query . '%')
                    ->orWhereHas(
                        'admins',
                        fn($a) =>
                        $a->where('name', 'like', '%' . $this->query . '%')
                    );
            }))
            ->when($this->fromdate, fn($q) => $q->whereDate('performed_at', '>=', $this->fromdate))
            ->when($this->todate,   fn($q) => $q->whereDate('performed_at', '<=', $this->todate))
            ->when(
                $this->selectedBloodType !== 'all',
                fn($q) =>
                $q->whereHas(
                    'inventory',
                    fn($i) =>
                    $i->where('blood_type', $this->selectedBloodType)
                )
            );

        $expiredBase = Expired_untis::with(['admins', 'inventory'])
            ->when($this->query, fn($q) => $q->where(function ($q2) {
                $q2->where('notes', 'like', '%' . $this->query . '%')
                    ->orWhere('related_entity_type', 'like', '%' . $this->query . '%')
                    ->orWhere('inventory_id', 'like', '%' . $this->query . '%')
                    ->orWhereHas(
                        'admins',
                        fn($a) =>
                        $a->where('name', 'like', '%' . $this->query . '%')
                    );
            }))
            ->when($this->fromdate, fn($q) => $q->whereDate('performed_at', '>=', $this->fromdate))
            ->when($this->todate,   fn($q) => $q->whereDate('performed_at', '<=', $this->todate))
            ->when(
                $this->selectedBloodType !== 'all',
                fn($q) =>
                $q->whereHas(
                    'inventory',
                    fn($i) =>
                    $i->where('blood_type', $this->selectedBloodType)
                )
            );

        $this->incomingCount = (clone $base)->where('movement_type', 'incoming')->count();
        $this->outgoingCount = (clone $base)->where('movement_type', 'outgoing')->count();
        $this->expiredCount  = (clone $expiredBase)->count();

        $moves = match ($this->activeTab) {
            'incoming' => (clone $base)->where('movement_type', 'incoming')->orderBy('performed_at', 'desc')->get(),
            'outgoing' => (clone $base)->where('movement_type', 'outgoing')->orderBy('performed_at', 'desc')->get(),
            'expired'  => (clone $expiredBase)->orderBy('performed_at', 'desc')->get(),
            default    => collect(),
        };

        return view('livewire.admins.inventory-movments', [
         
            'moves'      => $moves,
            'bloodTypes' => $this->bloodTypes,
        ]);
    }
}
