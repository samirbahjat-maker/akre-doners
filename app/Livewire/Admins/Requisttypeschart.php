<?php

namespace App\Livewire\Admins;

use App\Models\Recipient;
use Livewire\Component;

class Requisttypeschart extends Component
{
    public array $data = [];

    public function mount(): void
    {
        $types = ['Dialysis', 'Surgery', 'Thalassemia', 'Emergency', 'others'];

        // Single query with groupBy instead of N separate queries
        $counts = Recipient::query()
            ->whereIn('request_type', $types)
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