<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    protected $guarded = [];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
    public function reactions()
    {
        return $this->hasMany(Reaction::class, 'post_id');
    }


    public function comments()
    {
        return $this->hasMany(Comment::class,'post_id');
    }
}
