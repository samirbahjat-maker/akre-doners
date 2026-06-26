<?php

namespace App\Livewire\Admins;

use App\Models\Recipient;
use Livewire\Component;

class Allrecipients extends Component
{
    public $allrecipients = [];
    public $recipient_id, $name, $updatedonation_date, $recipient_date, $blood_type, $qty_units_needed, $status, $notes, $query;

    // ── Status filter checkboxes ──────────────────────────
    public array $selectedStatuses = ['requested', 'accepted', 'fulfilled', 'denied'];

    public function mount(): void
    {
        $this->allrecipients = $this->getRecipients();
    }

    // ── Shared query builder ──────────────────────────────
    private function getRecipients()
    {
        return Recipient::with('hospitals')
            ->when($this->query, fn($q) => $q->where(function ($q2) {
                $q2->where('name',       'like', '%' . $this->query . '%')
                   ->orWhere('blood_type','like', '%' . $this->query . '%')
                   ->orWhere('status',    'like', '%' . $this->query . '%');
            }))
            ->when(count($this->selectedStatuses) > 0,
                fn($q) => $q->whereIn('status', $this->selectedStatuses)
            )
            ->orderBy('request_date', 'desc')
            ->get();
    }

    // ── Re-filter whenever search or checkboxes change ────
    public function updatedQuery():           void { $this->allrecipients = $this->getRecipients(); }
    public function updatedSelectedStatuses(): void { $this->allrecipients = $this->getRecipients(); }

    // ── Delete ────────────────────────────────────────────
    public function deleterecipient(int $id): void
    {
        try {
            Recipient::findOrFail($id)->delete();
            session()->flash('success', 'Recipient deleted successfully!');
            $this->allrecipients = $this->getRecipients();
        } catch (\Exception $ex) {
            session()->flash('error', 'Failed to delete: ' . $ex->getMessage());
        }
    }

    // ── Edit ──────────────────────────────────────────────
    public function editRecipient(int $id): void
    {
        $r = Recipient::findOrFail($id);
        $this->recipient_id      = $r->id;
        $this->name              = $r->name;
        $this->updatedonation_date = \Carbon\Carbon::parse($r->request_date)->format('Y-m-d');
        $this->blood_type        = $r->blood_type;
        $this->qty_units_needed  = $r->qty_units_needed;
        $this->status            = $r->status;
        $this->notes             = $r->notes;
    }

    // ── Update ────────────────────────────────────────────
    public function updateDonation(): void
    {
        try {
            $this->validate([
                'updatedonation_date' => 'required|date',
                'blood_type'          => 'required|string',
                'qty_units_needed'    => 'nullable|numeric|min:0',
                'status'              => 'required|string',
                'notes'               => 'nullable|string',
            ]);

            Recipient::findOrFail($this->recipient_id)->update([
                'request_date'     => $this->updatedonation_date,
                'blood_type'       => $this->blood_type,
                'qty_units_needed' => $this->qty_units_needed,
                'status'           => $this->status,
                'notes'            => $this->notes,
            ]);

            session()->flash('success', 'Recipient updated successfully!');
            $this->allrecipients = $this->getRecipients();
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('error', 'Validation failed: ' . $e->getMessage());
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admins.allrecipients');
    }
}