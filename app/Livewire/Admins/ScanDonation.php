<?php

namespace App\Livewire\Admins;

use App\Models\Donation;
use App\Models\Recipient;
use App\Models\Hospital;
use App\Models\Transfusions;
use App\Models\Inventory_movments;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ScanDonation extends Component
{
    // ── Step 1: scan the donation barcode ─────────────────────
    public string   $serial      = '';
    public ?Donation $donation   = null;
    public string   $errorMsg    = '';
    public bool     $alreadyUsed = false;

    // ── Step 2: pick which recipient gets this blood ───────────
    public array  $pendingRecipients = []; // recipients waiting for this blood type
    public ?int   $selectedRecipient = null;
    public string $notes             = '';
    public bool   $confirmed         = false;

    public function mount(): void {}

    // ── Scan / type the barcode serial ────────────────────────
    public function findDonation(): void
    {
        $this->reset([
            'donation','errorMsg','alreadyUsed',
            'pendingRecipients','selectedRecipient','notes','confirmed'
        ]);

        $serial = trim($this->serial);
        if (! $serial) return;

        // Parse ID from  SN-00042-20260528
        preg_match('/SN-0*(\d+)-/', $serial, $m);
        $id = $m[1] ?? null;

        if (! $id) {
            $this->errorMsg = 'Invalid barcode. Please scan the donation sticker again.';
            return;
        }

        $donation = Donation::with('user')->find((int) $id);

        if (! $donation) {
            $this->errorMsg = "No donation found for: {$serial}";
            return;
        }

        if ($donation->status === 'disposed') {
            $this->donation    = $donation;
            $this->alreadyUsed = true;
            return;
        }

        if (! in_array($donation->status, ['stored', 'collected', 'testing'])) {
            $this->errorMsg = "This donation has status '{$donation->status}' and cannot be dispensed.";
            return;
        }

        $this->donation = $donation;

        // Find recipients waiting for compatible blood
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

        // Which recipient blood types can receive this donation's blood type?
        $canReceive = [];
        foreach ($compatibility as $recipientType => $donorTypes) {
            if (in_array($donation->blood_type, $donorTypes)) {
                $canReceive[] = $recipientType;
            }
        }

        $this->pendingRecipients = Recipient::with('hospitals')
            ->whereIn('blood_type', $canReceive)
            ->whereIn('status', ['requested', 'accepted'])
            ->where('qty_units_needed', '<=', $donation->qty_units)
            ->orderBy('request_date')
            ->get()
            ->toArray();
    }

    // ── Confirm: assign this exact blood unit to the recipient ─
    public function dispense(): void
    {
        if (! $this->donation || ! $this->selectedRecipient) {
            $this->errorMsg = 'Please select a recipient first.';
            return;
        }

        $recipient   = Recipient::with('hospitals')->findOrFail($this->selectedRecipient);
        $performedBy = Auth::guard('admin')->id();

        // Find the Blood_inventories row linked to this donation
        // (donation → inventory via blood_type match, or direct if you store inv_id on donation)
        $inventory = \App\Models\Blood_inventories::where('blood_type', $this->donation->blood_type)
            ->where('status', 'stored')
            ->where('qty_units', '>=', $recipient->qty_units_needed)
            ->first();

        // Create transfusion record
        Transfusions::create([
            'recipient_id'  => $recipient->id,
            'inventory_id'  => $inventory?->id,
            'blood_type'    => $this->donation->blood_type,
            'qty_units'     => $recipient->qty_units_needed,
            'transfused_at' => now(),
            'performed_by'  => $performedBy,
            'notes'         => 'Dispensed via barcode scan — Donation sticker: SN-'
                             . str_pad($this->donation->id, 5, '0', STR_PAD_LEFT)
                             . ' — ' . ($this->notes ?: 'No notes'),
        ]);

        // Log inventory movement
        if ($inventory) {
            Inventory_movments::create([
                'inventory_id'        => $inventory->id,
                'movement_type'       => 'outgoing',
                'qty_units'           => $recipient->qty_units_needed,
                'related_entity_type' => 'hospital_request',
                'related_entity_id'   => $recipient->id,
                'performed_by'        => $performedBy,
                'performed_at'        => now(),
                'notes'               => 'Scan-dispensed to ' . $recipient->name
                                       . ' at ' . ($recipient->hospitals->name ?? '—')
                                       . ' | Serial : SN-' . str_pad($this->donation->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd')
                                       . ', Used: ' . $inventory->blood_type,
            ]);

            // Deduct units from inventory
            $remaining = $inventory->qty_units - $recipient->qty_units_needed;
            $inventory->update(['qty_units' => max(0, $remaining)]);
        }

        // Mark the scanned donation as disposed
        $this->donation->update(['status' => 'disposed']);

        // Mark recipient as fulfilled
        $recipient->update(['status' => 'fulfilled']);

        $this->donation->refresh();
        $this->confirmed = true;
        $this->errorMsg  = '';
    }

    public function scanAnother(): void
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admins.scan-donation');
    }
}