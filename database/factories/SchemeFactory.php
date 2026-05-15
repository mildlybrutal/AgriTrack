<?php

namespace Database\Factories;

use App\Models\Scheme;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scheme>
 */
class SchemeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'scheme_code' => strtoupper(fake()->unique()->bothify('AGR-###')),
            'name' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'department' => 'Ministry of Agriculture',
            'eligibility_criteria' => fake()->paragraph(),
            'benefit_amount' => fake()->optional()->randomFloat(2, 1000, 100000),
            'benefit_type' => fake()->randomElement(['cash', 'subsidy', 'insurance', 'equipment', 'training', 'other']),
            'application_start_date' => now()->subMonth()->toDateString(),
            'application_end_date' => now()->addMonths(6)->toDateString(),
            'is_active' => true,
            'created_by' => User::factory(),
        ];
    }
}
