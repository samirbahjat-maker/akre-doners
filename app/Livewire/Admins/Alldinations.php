<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use App\Models\Donation;
use App\Models\Inventory_movments;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Alldinations extends Component
{
    public $alldonation = [];
    public $donation_id, $exdate, $user_name, $donation_date, $blood_type,
        $qty_units_needed, $status, $notes, $query;
    public $stickerUrl = null;

    // ── Status filter checkboxes ──────────────────────────
    public array $selectedStatuses = ['collected', 'testing', 'rejected'];

    public function mount(): void
    {
        $this->alldonation = $this->getDonations();
    }

    // ── Shared query ──────────────────────────────────────
    private function getDonations()
    {
        return Donation::with('user')
            ->where('status', '!=', 'stored')
            ->when($this->query, fn($q) => $q->where(function ($q2) {
                $q2->whereHas(
                    'user',
                    fn($u) =>
                    $u->where('name', 'like', '%' . $this->query . '%')
                        ->orWhere('phone_num', 'like', '%' . $this->query . '%')
                )
                    ->orWhere('blood_type', 'like', '%' . $this->query . '%')
                    ->orWhere('status', 'like', '%' . $this->query . '%');
            }))
            ->when(
                count($this->selectedStatuses) > 0,
                fn($q) => $q->whereIn('status', $this->selectedStatuses)
            )
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updatedQuery(): void
    {
        $this->alldonation = $this->getDonations();
    }
    public function updatedSelectedStatuses(): void
    {
        $this->alldonation = $this->getDonations();
    }

    // ── Testing ───────────────────────────────────────────
    public function testing(int $id): void
    {
        $test = Donation::findOrFail($id);
        $test->status = 'testing';
        $test->save();

        $serial = 'SN-' . str_pad($test->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');
        $this->stickerUrl = $this->generateSticker($test, null, $serial);
        $this->alldonation = $this->getDonations();

        $this->dispatch(
            'alert',
            type: 'Success',
            title: __('word.success_3'),
            text: __('word.on_the_test'),
            icon: 'success',
            postion: 'center',
            timer: 3000
        );
    }

    // ── Stored ────────────────────────────────────────────
    public function stored(int $id): void
    {

        try {
            $store = Donation::with('user')->findOrFail($id);
            $store->status = 'stored';
            $store->save();
            $serial = 'SN-' . str_pad($store->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');


            $inventoryrecord = Blood_inventories::create([
                'donation_id' => $store->id,
                'ex_date'     => Carbon::parse($store->donation_date)->addDays(30),
                'blood_type'  => $store->blood_type,
                'qty_units'   => $store->qty_units,
                'status'      => $store->status,
                'notes'       => $store->notes,
                'added_by'    => Auth::guard('admin')->id(),
            ]);

            Inventory_movments::create([
                'inventory_id'        => $inventoryrecord->id,
                'movement_type'       => 'incoming',
                'qty_units'           => $inventoryrecord->qty_units,
                'related_entity_type' => 'donation',
                'related_entity_id'   => $store->id,
                'performed_by'        => Auth::guard('admin')->user()->id,
                'performed_at'        => now(),
                'notes'               => 'Donor ID ' . $store->id . ', blood type ' . $store->blood_type."| Serial : ".$serial,
            ]);

            $this->stickerUrl = $this->generateSticker($store, $inventoryrecord, $serial);
            $this->alldonation = $this->getDonations();

            $this->dispatch(
                'alert',
                type: 'Success',
                title: __('word.success_3'),
                text: __('word.added_to_inventory'),
                icon: 'success',
                postion: 'center',
                timer: 3000
            );
            $this->dispatch('sticker-ready', url: $this->stickerUrl);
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

    // ── Generate sticker ──────────────────────────────────
    private function generateSticker(Donation $donation, ?Blood_inventories $inventory = null, ?string $serial = null): string
    {
        // Use passed serial or generate one if called standalone
        $serial ??= 'SN-' . str_pad($donation->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');

        $dir = storage_path('app/public/stickers');
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $filename = "sticker_{$donation->id}_" . now()->format('Ymd_His') . ".pdf";
        $path     = $dir . '/' . $filename;

        $statusColors = [
            'collected' => '#27AE60',
            'testing'   => '#F39C12',
            'rejected'  => '#C0392B',
            'stored'    => '#2980B9',
        ];

        $serial = 'SN-' . str_pad($donation->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');

        $generator   = new \Picqer\Barcode\BarcodeGeneratorHTML();
        $barcodeHtml = $generator->getBarcode($serial, $generator::TYPE_CODE_128, 1, 36);

        $data = [
            'donation'     => $donation,
            'inventory'    => $inventory,
            'statusColor'  => $statusColors[$donation->status] ?? '#95A5A6',
            'exDate'       => Carbon::parse($donation->donation_date)->addDays(30)->format('Y-m-d'),
            'donationDate' => Carbon::parse($donation->donation_date)->format('Y-m-d'),
            'serial'       => $serial,
            'barcodeHtml'  => $barcodeHtml,
        ];

        $pdf = Pdf::loadView('stickers.donation-sticker', $data)
            ->setPaper([0, 0, 170.08, 113.39], 'landscape');

        file_put_contents($path, $pdf->output());

        return asset('storage/stickers/' . $filename);
    }

    // ── Delete ────────────────────────────────────────────
    public function deletedonation(int $id): void
    {
        try {
            Donation::findOrFail($id)->delete();
            session()->flash('success', 'Donation deleted successfully!');
            $this->alldonation = $this->getDonations();
        } catch (\Exception $ex) {
            session()->flash('error', 'Failed to delete donation: ' . $ex->getMessage());
        }
    }

    // ── Update ────────────────────────────────────────────
    public function updateDonation(): void
    {
        try {
            $this->validate([
                'donation_date'    => 'required|date',
                'blood_type'       => 'required|string',
                'qty_units_needed' => 'nullable|numeric|min:0',
                'status'           => 'required|string',
                'notes'            => 'nullable|string',
            ]);

            Donation::findOrFail($this->donation_id)->update([
                'donation_date' => $this->donation_date,
                'blood_type'    => $this->blood_type,
                'qty_units'     => $this->qty_units_needed,
                'status'        => $this->status,
                'notes'         => $this->notes,
            ]);

            session()->flash('success', 'Donation updated successfully!');
            $this->alldonation = $this->getDonations();
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('error', 'Validation failed: ' . $e->getMessage());
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admins.alldinations');
    }
}
