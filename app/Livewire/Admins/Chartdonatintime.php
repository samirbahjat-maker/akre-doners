<?php

namespace App\Livewire\Admins;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Chartdonatintime extends Component
{
    public $donationTrend = [];

    public function mount()
    {
        // Example query: group donations by date
        $this->donationTrend = DB::table('donations')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($row) {
                return [
                    'date' => $row->date,
                    'total' => $row->total,
                ];
            });
    }

    public function render()
    {
        return view('livewire.admins.chartdonatintime', [
            'donationTrend' => $this->donationTrend
        ]);
    }
}
