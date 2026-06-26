<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use NotificationChannels\WebPush\HasPushSubscriptions;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable,HasPushSubscriptions;
        const BLOOD_TYPES = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
        const Cities = ['Erbil','Dohuk','Sulaymaniyah','karkuk'];
        const Duhok_d = ['Dohuk','Zaxo','Amedi','Akre','Semel'];
        const Sul_d = ['Sulaymaniyah','Ranya','Pishder','Dokan','Mawet','Chamchamal','Sharbazher','Penjwin','Said Sadiq'];
        const Erbil_d = ['Erbil','Soran','Shoman','Shaqlawa'];
        const Kerkuk_d = ['karkuk','Taze','Shwan','Reshad'];
         public static function getEnums(string $field): array
    {
        switch ($field) {
            case 'blood_type':
                return self::BLOOD_TYPES;
            case 'Cities':
                return self::Cities;
            case 'Dohuk_d':
                return self::Duhok_d;
            case 'Sulaymaniyah_d':
                return self::Sul_d;
            case 'Erbil_d':
                return self::Erbil_d;
            case 'karkuk_d':
                return self::Kerkuk_d;       
            default:
                return [];
        }
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = []; 

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',

        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
