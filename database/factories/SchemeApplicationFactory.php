<?php

namespace Database\Factories;

use App\Models\Farmer;
use App\Models\LandParcel;
use App\Models\Scheme;
use App\Models\SchemeApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchemeApplication>
 */
class SchemeApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'farmer_id' => Farmer::factory(),
            'scheme_id' => Scheme::factory(),
            'land_parcel_id' => LandParcel::factory(),
            'applied_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['pending', 'under_review', 'approved', 'rejected', 'disbursed']),
            'status_remarks' => fake()->optional()->sentence(),
            'benefit_disbursed_amount' => fake()->optional()->randomFloat(2, 1000, 50000),
            'disbursed_date' => fake()->optional()->dateTimeBetween('-3 months', 'now'),
            'processed_by' => null,
            'created_by' => User::factory(),
        ];
    }
}
