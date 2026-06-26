<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
   

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'accepted_by');
    }
    public function hospitals()
    {
        return $this->belongsTo(Hospital::class, 'hospital');
    }
    protected $guarded = [];
    const Status = ['requested', 'accepted', 'fulfilled', 'denied'];
    const r_types = ['Dialysis', 'Surgery', 'Thalassemia', 'Emergency', 'others'];
    public static function getEnumns(string $field): array
    {
        switch ($field) {
            case 'Status':
                return self::Status;
                case 'r_types':
                return self::r_types;
            default:
                return [];
        }
    }
}
