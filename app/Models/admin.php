<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use function Pest\Laravel\swap;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
use HasFactory;
    
    use Notifiable;
    protected $guarded = []; 
    protected $hidden = [
        'password',
        'remember_token',
    ];
    const Admin_for = ['superadmin','hospital_admin','staff'];
    
    public static function getEnumns(string $field):array{
         switch ($field) {
            case 'Admin_for':
                return self::Admin_for;
            
            default:
                return [];
        }
    }
}
