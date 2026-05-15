<?php

namespace Database\Factories;

use App\Models\Farmer;
use App\Models\LandParcel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LandParcel>
 */
class LandParcelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'farmer_id' => Farmer::factory(),
            'survey_number' => fake()->numerify('###/##'),
            'subdivision' => fake()->optional()->numerify('##'),
            'village' => fake()->city(),
            'taluka' => fake()->city(),
            'district' => fake()->randomElement(['Pune', 'Nashik', 'Nagpur', 'Amravati', 'Kolhapur', 'Solapur', 'Aurangabad', 'Satara']),
            'state' => 'Maharashtra',
            'area_acres' => fake()->randomFloat(3, 0.25, 12),
            'land_type' => fake()->randomElement(['irrigated', 'unirrigated', 'forest', 'wasteland']),
            'ownership_type' => fake()->randomElement(['owned', 'leased', 'shared']),
            'soil_type' => fake()->optional()->randomElement(['Black cotton', 'Alluvial', 'Red', 'Laterite', 'Sandy loam']),
            'water_source' => fake()->optional()->randomElement(['canal', 'well', 'borewell', 'rain_fed', 'other']),
            'crop_season' => fake()->optional()->randomElement(['kharif', 'rabi', 'zaid', 'perennial']),
            'current_crop' => fake()->optional()->randomElement(['Wheat', 'Rice', 'Cotton', 'Soybean', 'Sugarcane', 'Turmeric']),
            'remarks' => fake()->optional()->sentence(),
            'created_by' => User::factory(),
        ];
    }
}
