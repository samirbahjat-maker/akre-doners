<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Percentageoftypes extends Component
{
    public $totalUnits,$bloodTypes,$chartData = [];
    public function mount()
    {
        // Total units
        $this->totalUnits = Blood_inventories::sum('qty_units');

        // Grouped by blood type
        $this->bloodTypes = Blood_inventories::select('blood_type', DB::raw('SUM(qty_units) as total'))
            ->groupBy('blood_type')
            ->get();

        // Prepare chart data
        
        foreach ($this->bloodTypes as $bt) {
            $percentage = $this->totalUnits > 0 ? round(($bt->total / $this->totalUnits) * 100, 2) : 0;
            $this->chartData[] = [
                'blood_type' => $bt->blood_type,
                'percentage' => $percentage,
            ];
        }
    }
    public function render()
    {
        return view('livewire.admins.percentageoftypes');
    }
}
