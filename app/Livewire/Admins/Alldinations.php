<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use App\Models\Donation;
use App\Models\Inventory_movments;
use App\Models\User;
use Dompdf\Dompdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Alldinations extends Component
{
    public $alldonation = [];
    public $donation_id, $exdate, $user_name, $donation_date, $blood_type,
        $qty_units_needed, $status, $notes, $query;
    public $stickerUrl = null;

    public function mount()
    {
        $this->alldonation = Donation::with('user')
            ->where('status', '!=', 'stored')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function testing($id)
    {
        $test = Donation::findOrFail($id);
        $test->status = 'testing';
        $test->save();

        $this->alldonation = Donation::with('user')
            ->where('status', '!=', 'stored')
            ->orderBy('created_at', 'desc')
            ->get();
        $this->stickerUrl = $this->generateSticker($test, null);

        $this->dispatch(
            'alert',
            type: 'Success',
            title: 'Success!',
            text: 'On the test',
            icon: 'success',
            postion: 'center',
            timer: 3000
        );
    }

    public function stored($id)
    {
        try {
            $store = Donation::with('user')->findOrFail($id);
            $store->status = 'stored';
            $store->save();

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
                'notes'               => 'Donor ID ' . $store->id . ', blood type ' . $store->blood_type,
            ]);

            // ── Generate sticker ──────────────────────────────
            $this->stickerUrl = $this->generateSticker($store, $inventoryrecord);

            $this->alldonation = Donation::with('user')
                ->where('status', '!=', 'stored')
                ->orderBy('created_at', 'desc')
                ->get();

            $this->dispatch(
                'alert',
                type: 'Success',
                title: 'Success!',
                text: 'Added to inventory',
                icon: 'success',
                postion: 'center',
                timer: 3000
            );
            $this->dispatch('sticker-ready', url: $this->stickerUrl);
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

    private function generateSticker(Donation $donation, ?Blood_inventories $inventory = null): string
{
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

    $data = [
        'donation'     => $donation,
        'inventory'    => $inventory,
        'statusColor'  => $statusColors[$donation->status] ?? '#95A5A6',
        'exDate'       => $inventory ? Carbon::parse($inventory->ex_date)->format('Y-m-d') : 'N/A',
        'donationDate' => Carbon::parse($donation->donation_date)->format('Y-m-d'),
        'serial'       => 'SN-' . str_pad($donation->id, 5, '0', STR_PAD_LEFT)
            . '-' . now()->format('Ymd'),
    ];

    $dompdf = new Dompdf([
        'margin_top'    => 0,
        'margin_bottom' => 0,
        'margin_left'   => 0,
        'margin_right'  => 0,
        'dpi'           => 96,
        'isRemoteEnabled' => true,
    ]);

    $html = view('stickers.donation-sticker', $data)->render();
    $dompdf->loadHtml($html);
    $dompdf->setPaper([0, 0, 226.77, 141.73]);
    $dompdf->render();

    file_put_contents($path, $dompdf->output());

    return asset('storage/stickers/' . $filename);
}
    public function deletedonation($id)
    {
        try {
            Donation::findOrFail($id)->delete();
            session()->flash('success', 'Donation deleted successfully!');
            $this->alldonation = Donation::with('user')->get();
        } catch (\Exception $ex) {
            session()->flash('error', 'Failed to delete donation: ' . $ex->getMessage());
        }
    }

    public function updatedQuery()
    {
        $this->alldonation = Donation::whereHas('user', function ($q) {
            $q->where('name', 'like', '%' . $this->query . '%')
                ->orWhere('phone_num', 'like', '%' . $this->query . '%');
        })->orWhere('status', $this->query)
            ->orWhere('blood_type', $this->query)
            ->orderBy('created_at', 'desc')
            ->with('user')
            ->get();
    }


    public function updateDonation()
    {
        try {
            $this->validate([
                'donation_date'    => 'required|date',
                'blood_type'       => 'required|string',
                'qty_units_needed' => 'nullable|numeric|min:0',
                'status'           => 'required|string',
                'notes'            => 'nullable|string',
            ]);

            $donation = Donation::findOrFail($this->donation_id);
            $donation->update([
                'donation_date' => $this->donation_date,
                'blood_type'    => $this->blood_type,
                'qty_units'     => $this->qty_units_needed,
                'status'        => $this->status,
                'notes'         => $this->notes,
            ]);

            session()->flash('success', 'Donation updated successfully!');
            $this->alldonation = Donation::with('user')->get();
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('error', 'Validation failed: ' . $e->getMessage());
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update donation: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admins.alldinations');
    }
}
