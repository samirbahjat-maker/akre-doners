<?php 
namespace App\Livewire\Admins;

use Livewire\Component;
use App\Models\User;
use App\Models\Donation;
use App\Models\Inventory_movments;


class Reports extends Component
{
    public $usersCount;
    public $donationsByBloodType;
    public $donationsPerMonth;
    public $movementsCount;

    public function mount()
    {
        $this->usersCount = [
            'active' => User::where('status', 'active')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
        ];

        $this->donationsByBloodType = Donation::selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->pluck('total','blood_type');

        $this->donationsPerMonth = Donation::selectRaw('MONTH(donation_date) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total','month');

        $this->movementsCount = Inventory_movments::selectRaw('movement_type, COUNT(*) as total')
            ->groupBy('movement_type')
            ->pluck('total','movement_type');
    }

    public function render()
    {
        return view('livewire.admins.reports');
    }
}
