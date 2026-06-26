<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expired_untis extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    protected $table = 'expired_untis';
    public function movement()
    {
        return $this->hasOne(Inventory_movments::class, 'related_entity_id', 'id');
    }
    public function admins()
    {
        return $this->belongsTo(Admin::class, 'performed_by');
    }
    public function inventory()
    {
        return $this->belongsTo(\App\Models\Blood_inventories::class, 'inventory_id');
    }
}
