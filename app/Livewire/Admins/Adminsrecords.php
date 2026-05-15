<?php

namespace App\Livewire\Admins;

use App\Models\Admin;
use Livewire\Component;

class Adminsrecords extends Component
{
    public $admins = [], $perPage = 8, $query = '', $editrole;
    public $roles = [];
    public function mount()
    {
        $this->admins = Admin::latest()
            ->take($this->perPage)
            ->get();
    }


public function updatedRoles()
{
    $query = Admin::query();

    if (!empty($this->roles)) {
        $query->whereIn('role', $this->roles);
    }
    
    $this->admins = $query->latest()->take($this->perPage)->get();
}

    public function loadMore()
    {
        $this->perPage += 8;
        $this->admins = Admin::latest()
            ->take($this->perPage)
            ->get();
    }
    public function cahngerole($id)
    {
        try {
            $change = admin::findOrFail($id);
            $change->role = $this->editrole;
            $change->save();
            $this->dispatch(
                'alert',
                type: 'Success',
                title: 'Success!',
                text: 'The role changed to ' . $this->editrole,
                icon: 'success',
                postion: 'center',
                timer: 3000

            );
            $this->admins = Admin::latest()
                ->take($this->perPage)
                ->get();
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: 'Error!',
                text: 'The role not changed',
                icon: 'error',
                postion: 'center',
                timer: 3000

            );
        }
    }
    public function deleteadmin($id)
    {
        try {
            admin::findOrFail($id)->delete();
            $this->dispatch(
                'alert',
                type: 'Success',
                title: 'Success!',
                text: 'The admin is deleted ',
                icon: 'success',
                postion: 'center',
                timer: 3000

            );
            $this->admins = Admin::latest()
                ->take($this->perPage)
                ->get();
        } catch (\Exception $ex) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: 'Error!',
                text: 'Can not delete :' . $this->deletable->name,
                icon: 'error',
                postion: 'center',
                timer: 3000

            );
        }
    }

    public function updatedQuery()
    {
        $query = Admin::query();
        if (!empty($this->roles)) {
        $query->whereIn('role', $this->roles);
    }
        if ($this->query) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->query . '%')
                    ->orWhere('phone_num', 'like', '%' . $this->query . '%');
            });
        }

       

        $this->admins = $query->take(8)->get();
    }

    public function render()
    {
        return view('livewire.admins.adminsrecords');
    }
}
