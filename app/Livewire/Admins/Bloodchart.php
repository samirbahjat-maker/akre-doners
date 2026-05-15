<?php

namespace App\Livewire\Admins;

use App\Models\Expired_untis;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Carbon\Carbon;

class Bloodchart extends Component
{
    public $data, $requists, $exunites, $doners, $expiredCount, $incomingCount, $outgoingCount, $start, $end;

    public function mount()
    {
        $this->requists = Recipient::with('hospitals')->where('status', 'requested')->get();
        $this->exunites = Expired_untis::sum('qty_units');
        $this->doners = User::where('status', 'active')->count();
         $this->updateCounts();
    }
    
    public function updateCounts()
    {
      
            $this->start = Carbon::now()->startOfMonth();
            $this->end   = Carbon::now()->endOfMonth();
        

        $movements = DB::table('inventory__movements')
            ->join('blood_inventories', 'inventory__movements.inventory_id', '=', 'blood_inventories.id')
            ->select(
                'blood_inventories.blood_type',
                DB::raw("SUM(CASE WHEN inventory__movements.movement_type = 'incoming' THEN inventory__movements.qty_units ELSE 0 END) as total_incoming"),
                DB::raw("SUM(CASE WHEN inventory__movements.movement_type = 'outgoing' THEN inventory__movements.qty_units ELSE 0 END) as total_outgoing")
            )
            ->whereBetween('inventory__movements.performed_at', [$this->start, $this->end])
            ->groupBy('blood_inventories.blood_type')
            ->get();

       
        $expired = DB::table('expired_untis')
            ->join('blood_inventories', 'expired_untis.inventory_id', '=', 'blood_inventories.id')
            ->select(
                'blood_inventories.blood_type',
                DB::raw("SUM(expired_untis.qty_units) as total_expired")
            )
            ->whereBetween('expired_untis.performed_at', [$this->start, $this->end])
            ->groupBy('blood_inventories.blood_type')
            ->get();

        
        $data = [];
        foreach ($movements as $row) {
            $data[$row->blood_type] = [
                'blood_type'      => $row->blood_type,
                'total_incoming'  => $row->total_incoming,
                'total_outgoing'  => $row->total_outgoing,
                'total_expired'   => 0, // default
            ];
        }
        foreach ($expired as $row) {
            if (!isset($data[$row->blood_type])) {
                $data[$row->blood_type] = [
                    'blood_type'      => $row->blood_type,
                    'total_incoming'  => 0,
                    'total_outgoing'  => 0,
                    'total_expired'   => $row->total_expired,
                ];
            } else {
                $data[$row->blood_type]['total_expired'] = $row->total_expired;
            }
        }

        $this->data = array_values($data);

        // Totals for dashboard cards
        $this->expiredCount = abs(DB::table('expired_untis')
            ->whereBetween('performed_at', [$this->start, $this->end])
            ->sum('qty_units'));

        $this->incomingCount = DB::table('inventory__movements')
            ->where('movement_type', 'incoming')
            ->whereBetween('performed_at', [$this->start, $this->end])
            ->sum('qty_units');

        $this->outgoingCount = DB::table('inventory__movements')
            ->where('movement_type', 'outgoing')
            ->whereBetween('performed_at', [$this->start, $this->end])
            ->sum('qty_units');



    }

    public function render()
    {
        return view('livewire.admins.bloodchart');
    }
}
