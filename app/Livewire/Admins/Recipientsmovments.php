<?php

namespace App\Livewire\Admins;

use App\Models\Recipient;
use Livewire\Component;

class Recipientsmovments extends Component
{
    public $allmove, $query, $fromdate, $todate;
    public string $selectedStatus = 'all';

    public function mount(): void
    {
        $this->allmove = $this->getRecipients();
    }

    private function getRecipients()
    {
        return Recipient::with(['admin', 'hospitals'])
            ->when($this->query, fn($q) => $q->where(function ($q2) {
                $q2->where('name', 'like', '%' . $this->query . '%')
                   ->orWhere('status', $this->query)
                   ->orWhere('blood_type', $this->query)
                   ->orWhere('qty_units_needed', $this->query)
                   ->orWhere('hospital', 'like', '%' . $this->query . '%');
            }))
            ->when($this->fromdate, fn($q) => $q->where('request_date', '>=', $this->fromdate))
            ->when($this->todate,   fn($q) => $q->where('request_date', '<=', \Carbon\Carbon::parse($this->todate)->endOfDay()))
            ->when($this->selectedStatus !== 'all', fn($q) => $q->where('status', $this->selectedStatus))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function setStatus(string $status): void
    {
        $this->selectedStatus = $status;
        $this->allmove = $this->getRecipients();
    }

    public function updatedQuery():    void { $this->allmove = $this->getRecipients(); }
    public function updatedFromdate(): void { $this->allmove = $this->getRecipients(); }
    public function updatedTodate():   void { $this->allmove = $this->getRecipients(); }

    public function resetdate(): void
    {
        $this->reset(['fromdate', 'todate']);
        $this->allmove = $this->getRecipients();
    }

    public function render()
    {
        return view('livewire.admins.recipientsmovments');
    }
}