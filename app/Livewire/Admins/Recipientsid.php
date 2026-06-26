<?php

namespace App\Livewire\Admins;

use App\Models\recipient;
use Doctrine\Inflector\Rules\English\Rules;
use Livewire\Component;

class Recipientsid extends Component
{
    public $recipient, $status,$accepted;

    public function mount($recipient)
    {
        $this->recipient = recipient::findOrFail($recipient->id);
        $this->accepted = $this->recipient->status;
    }

    
    protected $rules = [
        'status' => 'required|in:requested,accepted,fulfilled,denied'
    ];
    public function update()
    {
        try {
            $recipientupdate = recipient::findOrFail($this->recipient->id);
            $this->validate();
            $recipientupdate->update([

                'status' => $this->status,
            ]);
            $this->dispatch(
                'alert',
                tpye: 'Success',
                title: __('word.success_3'),
                text: __('word.recipient_updated_successfully'),
                icon: 'success',
                postion: 'center',
                timer: 3000

            );
            
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                tpye: 'error',
                title: __('word.error_3'),
                text: __('word.recipient_fail'),
                icon: 'error',
                postion: 'center',
                timer: 2000

            );
        }
    }
    public function render()
    {
        return view('livewire.admins.recipientsid');
    }
}
