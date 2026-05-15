<?php

namespace App\Livewire\Admins;

use App\Models\Recipient;
use Livewire\Component;

class Allrecipients extends Component
{
    public $allrecipients = [];
    public $recipient_id, $name, $updatedonation_date,$recipient_date, $blood_type, $qty_units_needed, $status, $notes, $query;

    public function render()
    {
        return view('livewire.admins.allrecipients');
    }
    public function mount()
    {
        $this->allrecipients = Recipient::all();
    }
    public function deleterecipient($id)
    {
        try {
            Recipient::findOrFail($id)->delete();
            session()->flash('success', 'Donation deleted successfully!');
            $this->allrecipients = Recipient::all();
        } catch (\Exception $ex) {
            session()->flash('error', 'Failed to delete donation: ' . $ex->getMessage());
        }
    }
    public function updatedQuery()
    {
        $this->allrecipients = Recipient::where('name', 'like', '%' . $this->query . '%')
            ->orWhere('status', 'like', '%' . $this->query . '%')
            ->orWhere('blood_type', 'like', '%' . $this->query . '%')
            ->orWhere('hospital', 'like', '%' . $this->query . '%')
            ->get();
    }
    public function editRecipient($id)
    {
        $recipient = Recipient::findOrFail($id);
        $this->recipient_id = $recipient->id;
        $this->name = $recipient->name;
        $this->recipient_date = \Carbon\Carbon::parse($recipient->recipient_date)->format('Y-m-d');
        $this->blood_type = $recipient->blood_type;
        $this->qty_units_needed = $recipient->qty_units;
        $this->status = $recipient->status;
        $this->notes = $recipient->notes;
        
    }
    public function updateDonation()
    {
        try {
            // validate input first
            $this->validate([
                'recipient_date'    => 'required|date',
                'blood_type'       => 'required|string',
                'qty_units_needed' => 'nullable|numeric|min:0',
                'status'           => 'required|string',
                'notes'            => 'nullable|string',
            ]);

            // find donation record
            $recipient = Recipient::findOrFail($this->recipient_id);

            // update donation
            $recipient->update([
                'request_date' => $this->updatedonation_date,
                'blood_type'    => $this->blood_type,
                'qty_units_needed'     => $this->qty_units_needed,
                'status'        => $this->status,
                'notes'         => $this->notes,
            ]);

            // success message
            session()->flash('success', 'Donation updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // validation errors
            session()->flash('error', 'Validation failed: ' . $e->getMessage());
        } catch (\Exception $e) {
            // any other errors
            session()->flash('error', 'Failed to update donation: ' . $e->getMessage());
        }
    }
}
