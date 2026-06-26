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

    
    public function addrecipient()
    {

        try {
            $this->validate();
            $recipient = recipient::create([
                'name' => $this->name,
                'blood_type' => $this->blood_type,
                'hospital' => $this->hospital,
                'request_date' => now()->setTimezone('Asia/Baghdad'),
                'qty_units_needed' => $this->qty,
                'status' => $this->status,
                'request_type' => $this->r_type,
                'accepted_by' => Auth::guard('admin')->id(),
                'notes' => $this->notes,


            ]);



            $this->reset(['name', 'notes', 'hospital', 'qty', 'blood_type']);
            $this->status = '';


            $admins = Admin::all();
            foreach ($admins as $admin) {
                $admin->notify(new BloodRequestNotification($recipient));
            }
             $this->dispatch(
                    'alert',
                    type: 'Success',
                    title: __('word.success_2'),
                    text: __('word.recipient_updated_successfully'),
                    icon: 'success',
                    postion: 'center',
                    timer: 3000
                );
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'error',
                title: __('word.error_3'),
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
