<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blood_inventories extends Model
{
    protected $guarded = [];
    protected $table = 'blood_inventories';
    public function admins(){
        return $this->belongsTo(admin::class,'added_by');
    }
     public function donation(){
        return $this->belongsTo(donation::class,'donation_id');
    }
   
}
