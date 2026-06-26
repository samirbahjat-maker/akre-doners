<?php

namespace App\Livewire\Admins;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Isradyusersfordashbord extends Component
{
    public ?string $selectedBloodType = null;
    public bool $notificationSent = false;
    public array $notificationResponses = [];

    // Blood type compatibility map — who can DONATE TO the selected type
    private array $compatibility = [
        'A+'  => ['A+', 'A-', 'O+', 'O-'],
        'A-'  => ['A-', 'O-'],
        'B+'  => ['B+', 'B-', 'O+', 'O-'],
        'B-'  => ['B-', 'O-'],
        'AB+' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
        'AB-' => ['A-', 'B-', 'AB-', 'O-'],
        'O+'  => ['O+', 'O-'],
        'O-'  => ['O-'],
    ];

    public function selectBloodType(string $bt): void
    {
        if ($this->selectedBloodType === $bt) {
            $this->selectedBloodType = null;
            $this->notificationSent = false;
            $this->notificationResponses = [];
            return;
        }
        $this->selectedBloodType = $bt;
        $this->notificationSent = false;
        $this->notificationResponses = [];
    }

    private function getCompatibleTypes(): array
    {
        return $this->compatibility[$this->selectedBloodType] ?? [];
    }

    public function sendAlert(): void
    {
        if (! $this->selectedBloodType) return;

        $compatibleTypes = $this->getCompatibleTypes();

        $targets = User::where('is_ready', true)
            ->whereIn('blood_type', $compatibleTypes)
            ->get();

        if ($targets->isEmpty()) {
            session()->flash('alert_error', __('word.no_compatible_donors'));
            return;
        }

        DB::table('donor_responses')
            ->whereIn('user_id', $targets->pluck('id'))
            ->delete();

        $sent   = 0;
        $errors = [];

        foreach ($targets as $donor) {
            try {
                $donor->notify(new \App\Notifications\EmergencyDonorAlert($this->selectedBloodType));
                $sent++;
            } catch (\Exception $e) {
                $errors[] = "#{$donor->id}: " . $e->getMessage();
                \Illuminate\Support\Facades\Log::error('EmergencyDonorAlert failed', [
                    'donor_id' => $donor->id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        $this->notificationSent = true;

        if ($errors) {
            session()->flash('alert_error', 'Sent: ' . $sent . ' | Failed: ' . implode(', ', $errors));
        } else {
            session()->flash('alert_success', __('word.alert_sent_to', ['count' => $sent, 'type' => $this->selectedBloodType]));
        }
    }

    public function render()
    {
        $total = User::where('is_ready', true)->count();

        if ($this->selectedBloodType) {
            $compatibleTypes = $this->getCompatibleTypes();

            // Show all compatible donors when a blood type is selected
            $users = User::where('is_ready', true)
                ->whereIn('blood_type', $compatibleTypes)
                ->latest()
                ->get();

            if ($this->notificationSent) {
                $this->notificationResponses = DB::table('donor_responses')
                    ->whereIn('user_id', $users->pluck('id'))
                    ->pluck('response', 'user_id')
                    ->toArray();
            }
        } else {
            // No selection — show latest 5
            $users = User::where('is_ready', true)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('livewire.admins.isradyusersfordashbord', compact('users', 'total'));
    }
}