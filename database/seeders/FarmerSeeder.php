<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\LandParcel;
use App\Models\User;
use Illuminate\Database\Seeder;

class FarmerSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@agri.gov.in')->firstOrFail();

        $farmers = Farmer::factory()
            ->count(20)
            ->create(['created_by' => $user->id]);

        $farmers->each(function (Farmer $farmer) use ($user): void {
            LandParcel::factory()
                ->count(rand(1, 3))
                ->create([
                    'farmer_id' => $farmer->id,
                    'created_by' => $user->id,
                ]);
        });
    }
}
