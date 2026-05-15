<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;
use App\Models\Donation;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Donation>
 */
class DonationFactory extends Factory
{
    protected $model = Donation::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id, // creates a related user automatically
            'donation_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'blood_type' => $this->faker->randomElement(['A+','A-','B+','B-','AB+','AB-','O+','O-']),
            'qty_units' => $this->faker->numberBetween(1, 5),
            'status' => $this->faker->randomElement(['collected','testing','rejected','stored','disposed']),
            'notes' => $this->faker->optional()->sentence(),
        
        ];
    }
}
