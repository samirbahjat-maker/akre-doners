<?php

namespace App\Livewire\Admins;

use App\Models\User;
use Livewire\Component;
use Carbon\Carbon;

class Newusers extends Component
{
    public $users = [],$count_new_user;
    public function mount()
    {

        $this->users = User::where('created_at', '>=', Carbon::now()->subWeek())->where('status','inactive')
            ->latest()
            ->take(8)
            ->get();
        $this->count_new_user = User::where('created_at', '>=', Carbon::now()->subWeek())->where('status','inactive')->count();
    }
    public function active($id){
        $ac=User::findOrFail($id);
        $ac->status='active';
        $ac->save();
        $this->dispatch(
                        'alert',
                        type: 'Success',
                        title: __('word.actived'),
                        text: __('word.user_actived_successfully_2'),
                        icon: 'success',
                        postion: 'center',
                        timer: 3000

                    );
            $this->dispatch('reloadPage');

    }
    public function render()
    {
        return view('livewire.admins.newusers');
    }
}
