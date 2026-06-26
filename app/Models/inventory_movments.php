<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory_movments extends Model
{
    protected $table = 'inventory__movements';
    public $timestamps = false;

    protected $guarded = [];
    public function admins()
    {
        return $this->belongsTo(Admin::class, 'performed_by');
    }
    public function expiredUnit()
    {
        return $this->hasOne(Expired_untis::class, 'inventory_id', 'inventory_id');
    }
    public function inventory()
    {
        return $this->belongsTo(\App\Models\Blood_inventories::class, 'inventory_id');
    }
    
}
