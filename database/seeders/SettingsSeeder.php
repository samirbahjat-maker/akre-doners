<?php

namespace Database\Seeders;

use App\Models\settings_table;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // Contact info
            'contact_email'   => 'info@9880bloodbank.com',
            'contact_phone'   => '+964 750 000 0000',
            'contact_address' => 'Akre, Duhok, Kurdistan Region',
            'contact_hours'   => 'Sat – Thu: 8:00 AM – 4:00 PM',

            // System info
            'site_name'       => '9880 Blood Bank',
            'site_description'=> 'Blood Bank Management System',

            // Social
            'facebook_url'    => '',
            'instagram_url'   => '',
            'twitter_url'     => '',

            // Donation rules
            'min_donor_age'   => '18',
            'max_donor_age'   => '65',
            'donation_interval_days' => '90',
        ];

        foreach ($defaults as $key => $value) {
            settings_table::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}