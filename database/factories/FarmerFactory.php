<?php

namespace Database\Factories;

use App\Models\Farmer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Farmer>
 */
class FarmerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'father_name' => fake()->name('male'),
            'date_of_birth' => fake()->dateTimeBetween('-70 years', '-21 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'category' => fake()->randomElement(['general', 'obc', 'sc', 'st']),
            'mobile' => fake()->unique()->numerify('9#########'),
            'aadhaar_number' => fake()->unique()->numerify('############'),
            'email' => fake()->optional()->safeEmail(),
            'address_village' => fake()->city(),
            'address_taluka' => fake()->city(),
            'address_district' => fake()->randomElement(['Pune', 'Nashik', 'Nagpur', 'Amravati', 'Kolhapur', 'Solapur', 'Aurangabad', 'Satara']),
            'address_state' => 'Maharashtra',
            'address_pincode' => fake()->numerify('4#####'),
            'bank_account_number' => fake()->optional()->numerify('###########'),
            'bank_ifsc' => fake()->optional()->bothify('SBIN0#####'),
            'bank_name' => fake()->optional()->randomElement(['State Bank of India', 'Bank of Maharashtra', 'Punjab National Bank', 'Union Bank of India']),
            'is_active' => true,
            'created_by' => User::factory(),
        ];
    }
}
