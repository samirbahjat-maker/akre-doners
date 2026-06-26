<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact_messages_table extends Model
{
     protected $table = 'contact_messages';
     protected $fillable = ['name', 'email', 'subject', 'message', 'status'];
}
