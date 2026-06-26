<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use App\Models\Inventory_movments;
use App\Models\Recipient;
use App\Models\Transfusions;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Allrequest extends Component
{
    public $allrequest, $inventory, $inv_id;
    public function mount()
    {
        $this->allrequest = Recipient::where('status', 'requested')->get();
    }
    public function accepted($id)
    {
        $this->inventory = Blood_inventories::all();

        // Blood type compatibility map (order matters - preferred type first)
        $compatibility = [
            'O-'  => ['O-'],
            'O+'  => ['O+', 'O-'],
            'A-'  => ['A-', 'O-'],
            'A+'  => ['A+', 'A-', 'O+', 'O-'],
            'B-'  => ['B-', 'O-'],
            'B+'  => ['B+', 'B-', 'O+', 'O-'],
            'AB-' => ['AB-', 'A-', 'B-', 'O-'],
            'AB+' => ['AB+', 'AB-', 'A+', 'A-', 'B+', 'B-', 'O+', 'O-'],
        ];

        try {
            $acceptable = Recipient::with('hospitals')->findOrFail($id);
            $bloodType  = $acceptable->blood_type;

            if (!array_key_exists($bloodType, $compatibility)) {
                $this->dispatch(
                    'alert',
                    type: 'Error',
                    title: __('word.error_4'),
                    text: __('word.unknown_blood_type'),
                    icon: 'Error',
                    postion: 'center',
                    timer: 3000
                );
                return;
            }

            $inv_id = blood_inventories::whereIn('blood_type', $compatibility[$bloodType])
            ->where('status', 'stored')
            ->where('qty_units', '>', $acceptable->qty_units_needed)->first();

            if (!$inv_id) {
                $this->dispatch(
                    'alert',
                    type: 'Error',
                    title: __('word.error_4'),
                    text: __('word.dont_have_matched_blood_type'),
                    icon: 'error',
                    postion: 'center',
                    timer: 3000
                );
                $this->allrequest = Recipient::where('status', 'requested')->get();
                return;
            }

            try {
                $performedBy = auth()->guard('admin')->user()->id;
                $notes       = 'Sent to ' . $acceptable->hospitals->name . ' Hospital blood type ' . $bloodType . ', Used: ' . $inv_id->blood_type;

                Transfusions::create([
                    'recipient_id' => $id,
                    'inventory_id' => $inv_id->id,
                    'blood_type'   => $bloodType,
                    'qty_units'    => $acceptable->qty_units_needed,
                    'transfused_at' => now(),
                    'performed_by' => $performedBy,
                    'notes'        => null,
                ]);

                Inventory_movments::create([
                    'inventory_id'        => $inv_id->id,
                    'movement_type'       => 'outgoing',
                    'qty_units'           => $acceptable->qty_units_needed,
                    'related_entity_type' => 'hospital_request',
                    'related_entity_id'   => $acceptable->id,
                    'performed_by'        => $performedBy,
                    'performed_at'        => now(),
                    'notes'               => $notes,
                ]);

                if ($inv_id->qty_units >= $acceptable->qty_units_needed) {
                    $remainunites = $inv_id->qty_units - $acceptable->qty_units_needed;
                    if ($remainunites == 0) {
                        blood_inventories::findOrFail($inv_id->id)->qty_units = 0 ;
                    } else {
                        $minus = blood_inventories::findOrFail($inv_id->id);
                        $minus->qty_units = $remainunites;
                        $minus->save();
                    }
                }

                $acceptable->status = 'accepted';
                $acceptable->save();

                $this->dispatch(
                    'alert',
                    type: 'Success',
                    title: __('word.accepted_2'),
                    text: __('word.request_accepted_successfully'),
                    icon: 'success',
                    postion: 'center',
                    timer: 3000
                );
            } catch (\Exception $ex) {
                $this->dispatch(
                    'alert',
                    type: 'Error',
                    title: __('word.error_4'),
                    text: $ex->getMessage(),
                    icon: 'Error',
                    postion: 'center',
                    timer: 3000
                );
            }

            $this->allrequest = Recipient::where('status', 'requested')->get();
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: __('word.error_4'),
                text: __('word.accepted_request_fail'),
                icon: 'Error',
                postion: 'center',
                timer: 3000
            );
        }
    }
    public function denied($id)
    {
        try {

            $acceptable = recipient::findOrFail($id);
            $acceptable->status = 'denied';
            $acceptable->save();
            $this->dispatch(
                'alert',
                type: 'Success',
                title: __('word.denied_2'),
                text: __('word.request_denied_successfully'),
                icon: 'success',
                postion: 'center',
                timer: 3000

            );
            $this->allrequest = recipient::where('status', 'requested')->get();
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: __('word.error_4'),
                text: __('word.denied_request_fail'),
                icon: 'Error',
                postion: 'center',
                timer: 3000

            );
        }
    }
    public function fulfilled($id)
    {
        try {

            $acceptable = recipient::findOrFail($id);
            $acceptable->status = 'fulfilled';
            $acceptable->save();
            $this->dispatch(
                'alert',
                type: 'Success',
                title: __('word.fulfilled_2'),
                text: __('word.request_fulfilled_successfully'),
                icon: 'success',
                postion: 'center',
                timer: 3000

            );
            $this->allrequest = recipient::where('status', 'requested')->get();
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: __('word.error_4'),
                text: __('word.fulfilled_request_fail'),
                icon: 'Error',
                postion: 'center',
                timer: 3000

            );
        }
    }
    public function render()
    {
        return view('livewire.admins.allrequest');
    }
}
