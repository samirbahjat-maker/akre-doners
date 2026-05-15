<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory
{
    public function definition(): array
    {
        // List of stored images you already have in storage/app/public/profile_images
        $storedImages = [
            'profile_images/3PPOy38JQxsrjhEVXGaFNL3t1OyhNcGUrWOiuC0M.png',
            'profile_images/1764857107_bmw-serie-2-gran-coupe-1.jpg',
            'profile_images/1764857107_bmw-serie-2-gran-coupe-2.jpg',
        ];

        return [
            'name'       => $this->faker->name(),
            'role'       => $this->faker->randomElement(['superadmin','hospital_admin','staff']),
            'phone_num'  => $this->faker->numerify('+9647########'),
            'email'      => $this->faker->unique()->safeEmail(),
            'password'   => Hash::make('password'), // default password
            'birthday'   => $this->faker->optional()->date(),
            'img_path'   => $this->faker->randomElement($storedImages),
            'remember_token' => Str::random(10),
        ];
    }
}
