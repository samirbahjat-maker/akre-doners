<?php

namespace App\Livewire\Admins;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Chartdonatintime extends Component
{
    public $donationTrend = [];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $start = Carbon::now()->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        $this->donationTrend = DB::table('donations')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get()
            ->map(fn ($row) => [
                'date'  => Carbon::parse($row->date)->format('d M'),
                'total' => $row->total,
            ]);
    }

    public function render()
    {
        return view('livewire.admins.chartdonatintime', [
            'donationTrend' => $this->donationTrend,
        ]);
    }
}