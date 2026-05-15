<?php

namespace App\Livewire\Admins;

use App\Models\Admin;
use App\Models\Hospital;
use App\Models\Blood_inventories;
use App\Models\Transfusions;
use App\Models\Inventory_movments;

use App\Models\Recipient;
use App\Models\User;
use App\Notifications\BloodRequestNotification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Addrecipients extends Component
{
    public $bloodTypes = [], $statusarr = [], $r_types = [], $hospitals = [];
    public $name = '', $blood_type, $hospital, $qty, $status, $notes, $r_type;

    public  $inventory, $inv_id;

    public function mount()
    {
        $this->bloodTypes = User::getEnums('blood_type');
        $this->statusarr = Recipient::getEnumns('Status');
        $this->r_types = Recipient::getEnumns('r_types');
        $this->status = 'requested';
        $this->hospitals = Hospital::get();
    }

    protected $rules = [
        'name' => 'required|string|max:255',
        'blood_type' => 'required|in:A+,B+,AB+,AB-,B-,A-,O-,O+',
        'hospital' => 'required|numeric',
        'status' => 'required|in:requested,accepted,fulfilled,denied',
        'r_type' => 'required|in:Dialysis,Surgery,Thalassemia,Emergency,others',
        'qty' => 'required|numeric|min:0',
        'notes' => 'string|max:1020|nullable'

    ];

    private function processBloodRequest($recipient, string $status): void
    {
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
            try {
                $acceptable = Recipient::with('hospitals')->findOrFail($recipient->id);
                $bloodType  = $acceptable->blood_type;

                if (!array_key_exists($bloodType, $compatibility)) {
                    $this->dispatch(
                        'alert',
                        type: 'Error',
                        title: 'Error!',
                        text: 'Unknown blood type!',
                        icon: 'Error',
                        postion: 'center',
                        timer: 3000
                    );
                    return;
                }

                $inv_id = blood_inventories::whereIn('blood_type', $compatibility[$bloodType])
                    ->where('status', 'stored')
                    ->where('qty_units', '>=', $acceptable->qty_units_needed)
                    ->first();

                if (!$inv_id) {
                    $this->dispatch(
                        'alert',
                        type: 'Error',
                        title: 'Error!',
                        text: 'Dont Have This Blood Type',
                        icon: 'Error',
                        postion: 'center',
                        timer: 3000
                    );
                    return;
                }

                $performedBy = auth()->guard('admin')->user()->id;

                Transfusions::create([
                    'recipient_id'  => $recipient->id,
                    'inventory_id'  => $inv_id->id,
                    'blood_type'    => $bloodType,
                    'qty_units'     => $acceptable->qty_units_needed,
                    'transfused_at' => now(),
                    'performed_by'  => $performedBy,
                    'notes'         => null,
                ]);

                Inventory_movments::create([
                    'inventory_id'        => $inv_id->id,
                    'movement_type'       => 'outgoing',
                    'qty_units'           => $acceptable->qty_units_needed,
                    'related_entity_type' => 'hospital_request',
                    'related_entity_id'   => $acceptable->id,
                    'performed_by'        => $performedBy,
                    'performed_at'        => now(),
                    'notes'               => 'Sent to ' . $acceptable->hospitals->name . ' Hospital, Requested: ' . $bloodType . ', Used: ' . $inv_id->blood_type,
                ]);

                $remainunites = $inv_id->qty_units - $acceptable->qty_units_needed;
                if ($remainunites == 0) {
                    $inv_id->qty_units = 0;
                    $inv_id->save();
                } else {
                    $inv_id->qty_units = $remainunites;
                    $inv_id->save();
                }

                $acceptable->status = $status;
                $acceptable->save();

                $label = ucfirst($status);
                $this->dispatch(
                    'alert',
                    type: 'Success',
                    title: $label . '!',
                    text: 'Request ' . $status . ' successfully!',
                    icon: 'success',
                    postion: 'center',
                    timer: 3000
                );
            } catch (\Exception $ex) {
                $this->dispatch(
                    'alert',
                    type: 'Error',
                    title: 'Error!',
                    text: $ex->getMessage(),
                    icon: 'Error',
                    postion: 'center',
                    timer: 3000
                );
            }
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: 'Error!',
                text: 'Request Failed!',
                icon: 'Error',
                postion: 'center',
                timer: 3000
            );
        }
    }
    public function addrecipient()
    {

        try {
            $this->validate();
            $recipient = recipient::create([
                'name' => $this->name,
                'blood_type' => $this->blood_type,
                'hospital' => $this->hospital,
                'request_date' => now(),
                'qty_units_needed' => $this->qty,
                'status' => $this->status,
                'request_type' => $this->r_type,
                'accepted_by' => Auth::guard('admin')->id(),
                'notes' => $this->notes,


            ]);


            if ($this->status == 'accepted') {
                $this->inventory = Blood_inventories::all();
                $this->processBloodRequest($recipient, 'accepted');
            } elseif ($this->status == 'fulfilled') {
                $this->inventory = Blood_inventories::all();
                $this->processBloodRequest($recipient, 'fulfilled');
            }

            $this->reset(['name', 'notes', 'hospital', 'qty', 'blood_type']);
            $this->status = '';


            $admins = Admin::all();
            foreach ($admins as $admin) {
                $admin->notify(new BloodRequestNotification($recipient));
            }
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'error',
                title: 'error!',
                text: $ex->getMessage(),
                icon: 'error',
                postion: 'center',
                timer: 2000

            );
        }
    }
    public function render()
    {
        return view(
            'livewire.admins.addrecipients',
            ['notifications' => Auth::guard('admin')->user()->notifications]
        );
    }
}
