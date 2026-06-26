<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blood_inventories extends Model
{
    protected $guarded = [];
    protected $table = 'blood_inventories';
    public function admins()
    {
        return $this->belongsTo(Admin::class, 'added_by');
    }
    public function donation()
    {
        return $this->belongsTo(Donation::class, 'donation_id');
    }
    public function movements()
    {
        return $this->hasMany(\App\Models\Inventory_movments::class, 'inventory_id');
    }
}
