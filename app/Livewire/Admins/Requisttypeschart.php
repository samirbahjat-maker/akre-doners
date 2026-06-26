<?php

namespace App\Livewire\Admins;

use App\Models\Recipient;
use Livewire\Component;
use Carbon\Carbon;

class Requisttypeschart extends Component
{
    public array $data = [];

    public function mount(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $types = ['Dialysis', 'Surgery', 'Thalassemia', 'Emergency', 'others'];

        $start = Carbon::now()->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        $counts = Recipient::query()
            ->whereIn('request_type', $types)
            ->whereBetween('request_date', [$start, $end])
            ->selectRaw('request_type, COUNT(*) as total')
            ->groupBy('request_type')
            ->pluck('total', 'request_type');

        $this->data = collect($types)->map(fn ($type) => [
            'request_type' => $type,
            'total'        => $counts->get($type, 0),
        ])->values()->all();
    }

    public function render()
    {
        return view('livewire.admins.requisttypeschart');
    }
}