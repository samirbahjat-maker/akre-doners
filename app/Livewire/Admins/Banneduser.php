<?php

namespace App\Livewire\Admins;

use App\Models\Banned;
use App\Models\banned as ModelsBanned;
use App\Models\User;
use Livewire\Component;

class Banneduser extends Component
{
    public $users = [], $perPage = 8, $reason, $query = '';

    public function mount()
    {
        $this->users = Banned::latest()
            ->take($this->perPage)
            ->with(['admin', 'user'])
            ->get();
    }


    public function updatedQuery()
    {
        $this->users = Banned::whereHas('user', function ($q) {
            $q->where('name', 'like', '%' . $this->query . '%')
                ->orWhere('phone_num', 'like', '%' . $this->query . '%')
                ->orWhere('blood_type', 'like', '%' . $this->query . '%');
        })
            ->take(8)
            ->with(['admin', 'user'])
            ->get();
    }

    public function loadMore()
    {
        $this->perPage += 8;
        $this->users = Banned::latest()
            ->take($this->perPage)
            ->get();
    }

    public function active($id)
    {
        $activate = ModelsBanned::findOrFail($id);
        $finduser = $activate->user_id;
        $finded = User::findOrFail($finduser);
        $finded->status = 'active';

        $finded->save();

        $this->dispatch(
            'alert',
            type: 'Success',
            title: __('word.success_3'),
            text: __('word.user_actived_successfully'),
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        $activate->delete();
        
    }
 public function inactive($id)
    {
        $activate = User::findOrFail($id);
        $activate->status = 'inactive';
        $activate->save();
        $this->dispatch(
            'alert',
            type: 'Success',
            title: __('word.success_3'),
            text: __('word.user_inactived_successfully'),
            icon: 'success',
            postion: 'center',
            timer: 3000

        );
        
    }
    public function render()
    {
        return view('livewire.admins.banneduser');
    }
}
