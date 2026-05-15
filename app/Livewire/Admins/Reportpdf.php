<?php

namespace App\Livewire\Admins;

use App\Models\Blood_inventories;
use App\Models\Recipient;
use App\Models\User;
use Livewire\Component;

class Reportpdf extends Component
{
    // ── Filters ───────────────────────────────────────────────────
    public ?string $startDate = null;
    public ?string $endDate   = null;
    public string  $bloodType = '';

    // ── Section toggles ───────────────────────────────────────────
    public bool $usersummary       = true;
    public bool $bdt               = true;
    public bool $storedUnits       = true;
    public bool $inventoryStatus   = true;
    public bool $requestSummary    = true;
    public bool $requestByHospital = true;
    public bool $donorActivity     = true;
    public bool $criticalBlood     = true;

    // ── Data ──────────────────────────────────────────────────────
    public array $usersCount           = [];
    public array $donationsByBloodType = [];
    public array $storedByBloodType    = [];
    public array $inventoryByStatus    = [];
    public array $requestsByType       = [];
    public array $requestsByStatus     = [];
    public array $requestsByHospital   = [];
    public array $topDonors            = [];
    public array $criticalBloodTypes   = [];
    public int   $totalDonations       = 0;
    public int   $totalRequests        = 0;

    public function mount(): void
    {
        $this->loadData();
    }
    public function updated(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        // ── Users ─────────────────────────────────────────────────
        $userQ = User::query();
        if ($this->startDate && $this->endDate) {
            $userQ->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }
        
        $this->usersCount = [
            'active'    => (clone $userQ)->where('status', 'active')->count(),
            'suspended' => (clone $userQ)->where('status', 'suspended')->count(),
            'total'     => (clone $userQ)->count(),
            'byStatus'  => (clone $userQ)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
        ];
        // ── Inventory base query ──────────────────────────────────
        $donQ = Blood_inventories::query();
        if ($this->bloodType)                        $donQ->where('blood_type', $this->bloodType);
        if ($this->startDate && $this->endDate)      $donQ->whereBetween('created_at', [$this->startDate, $this->endDate]);

        $this->donationsByBloodType = (clone $donQ)
            ->selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->pluck('total', 'blood_type')
            ->toArray();

        $this->totalDonations = array_sum($this->donationsByBloodType);

        $this->inventoryByStatus = (clone $donQ)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // ── Stored units per blood type ───────────────────────────
        $this->storedByBloodType = Blood_inventories::query()
            ->where('status', 'stored')
            ->when($this->bloodType, fn($q) => $q->where('blood_type', $this->bloodType))
            ->when($this->startDate && $this->endDate, fn($q) => $q->whereBetween('created_at', [$this->startDate, $this->endDate]))
            ->selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->orderBy('blood_type')
            ->pluck('total', 'blood_type')
            ->toArray();

        $this->criticalBloodTypes = Blood_inventories::query()
            ->where('status', 'stored')
            ->when($this->bloodType, fn($q) => $q->where('blood_type', $this->bloodType))
            ->selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->having('total', '<', 5)
            ->pluck('total', 'blood_type')
            ->toArray();

        $this->topDonors = Blood_inventories::query()
            ->join('donations', 'blood_inventories.donation_id', '=', 'donations.id')
            ->join('users', 'donations.user_id', '=', 'users.id')
            ->when($this->startDate && $this->endDate, fn($q) => $q->whereBetween('blood_inventories.created_at', [$this->startDate, $this->endDate]))
            ->selectRaw('donations.user_id, users.name, COUNT(*) as total')
            ->groupBy('donations.user_id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn($row) => ['name' => $row->name, 'total' => $row->total])
            ->toArray();

        // ── Requests ─────────────────────────────────────────────
        $reqQ = Recipient::query();
        if ($this->startDate && $this->endDate) $reqQ->whereBetween('request_date', [$this->startDate, $this->endDate]);
        if ($this->bloodType)                   $reqQ->where('blood_type', $this->bloodType);

        $this->totalRequests = (clone $reqQ)->count();

        $this->requestsByType = (clone $reqQ)
            ->selectRaw('request_type, COUNT(*) as total')
            ->groupBy('request_type')
            ->pluck('total', 'request_type')
            ->toArray();

        $this->requestsByStatus = (clone $reqQ)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $this->requestsByHospital = (clone $reqQ)
            ->join('hospitals', 'recipients.hospital', '=', 'hospitals.id')
            ->selectRaw('hospitals.name as hospital, COUNT(*) as total')
            ->groupBy('hospitals.name')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'hospital')
            ->toArray();
    }

    protected function reportQueryString(string $size = 'A4'): string
    {
        return http_build_query([
            'size'              => $size,
            'startDate'         => $this->startDate,
            'endDate'           => $this->endDate,
            'bloodType'         => $this->bloodType,
            'usersummary'       => $this->usersummary       ? '1' : '0',
            'bdt'               => $this->bdt               ? '1' : '0',
            'storedUnits'       => $this->storedUnits       ? '1' : '0',
            'inventoryStatus'   => $this->inventoryStatus   ? '1' : '0',
            'requestSummary'    => $this->requestSummary    ? '1' : '0',
            'requestByHospital' => $this->requestByHospital ? '1' : '0',
            'donorActivity'     => $this->donorActivity     ? '1' : '0',
            'criticalBlood'     => $this->criticalBlood     ? '1' : '0',
        ]);
    }

    public function exportReport(string $size = 'A4'): void
    {
        $url = route('admin.report.export') . '?' . $this->reportQueryString($size);
        $this->dispatch('open-url', url: $url);
    }

    public function render()
    {
        return view('livewire.admins.reportpdf');
    }
}
