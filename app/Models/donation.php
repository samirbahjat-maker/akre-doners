<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donation extends Model
{
    use HasFactory;
    protected $guarded = [];
    const STATUES = ['collected', 'testing', 'rejected', 'stored',];
    public static function getEnumns(string $field): array
    {
        switch ($field) {
            case 'STATUES':
                return self::STATUES;

            default:
                return [];
        }
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
