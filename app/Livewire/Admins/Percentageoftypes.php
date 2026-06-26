<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Carbon\Carbon;

class Percentageoftypes extends Component
{
    public $totalUnits, $bloodTypes, $chartData = [];
    public $period = 'month';

    public function mount()
    {
        $this->updateChart();
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
        $this->updateChart();
        $this->dispatch('pieChartUpdated', chartData: $this->chartData);
    }

    public function updateChart()
    {
        [$start, $end] = match ($this->period) {
            'week'  => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'year'  => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            default => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
        };

        // Get movements (incoming - outgoing) per blood type in the period
        $movements = DB::table('inventory__movements')
            ->join('blood_inventories', 'inventory__movements.inventory_id', '=', 'blood_inventories.id')
            ->select(
                'blood_inventories.blood_type',
                DB::raw("SUM(CASE WHEN movement_type = 'incoming' THEN inventory__movements.qty_units
                       WHEN movement_type = 'outgoing' THEN -inventory__movements.qty_units
                       ELSE 0 END) as net_units")
            )
            ->whereBetween('inventory__movements.performed_at', [$start, $end])
            ->groupBy('blood_inventories.blood_type')
            ->get();

        $this->totalUnits = $movements->sum(fn($r) => max($r->net_units, 0));

        $this->chartData = $movements
            ->filter(fn($r) => $r->net_units > 0)
            ->map(function ($r) {
                $percentage = $this->totalUnits > 0
                    ? round(($r->net_units / $this->totalUnits) * 100, 2)
                    : 0;
                return [
                    'blood_type' => $r->blood_type,
                    'percentage' => $percentage,
                ];
            })->values()->toArray();
    }

    public function render()
    {
        return view('livewire.admins.percentageoftypes');
    }
}
