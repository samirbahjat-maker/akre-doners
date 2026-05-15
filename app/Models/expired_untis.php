<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class expired_untis extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    protected $table = 'expired_untis';
    public function movement()
    {
        return $this->hasOne(inventory_movments::class, 'related_entity_id', 'id');
    }
    public function admins(){
        return $this->belongsTo(admin::class,'performed_by');
    }
}
