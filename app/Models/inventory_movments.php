<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inventory_movments extends Model
{
    protected $table = 'inventory__movements';
    public $timestamps = false;

    protected $guarded = [];
    public function admins(){
        return $this->belongsTo(admin::class,'performed_by');
    }
    public function expiredUnit()
{
    return $this->hasOne(expired_untis::class, 'inventory_id', 'inventory_id');
}

}
