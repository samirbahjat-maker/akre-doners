<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class banned extends Model
{
    protected $guarded = [];
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    public function admin(){
        return $this->belongsTo(admin::class,'banned_by');
    }
    
}
