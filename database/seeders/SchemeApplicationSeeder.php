<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\Scheme;
use App\Models\SchemeApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchemeApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@agri.gov.in')->firstOrFail();

        // Only get farmers that HAVE at least one land parcel
        $farmers = Farmer::has('landParcels')->with('landParcels')->get();
        $schemes = Scheme::all();

        if ($farmers->isEmpty() || $schemes->isEmpty()) {
            $this->command->warn("Skipping Applications: No eligible farmers or schemes found.");
            return;
        }

        SchemeApplication::factory()
            ->count(30)
            ->make(['created_by' => $user->id])
            ->each(function (SchemeApplication $application) use ($farmers, $schemes): void {
                $farmer = $farmers->random();

                $application->farmer_id = $farmer->id;
                $application->scheme_id = $schemes->random()->id;
                // Now this is guaranteed to have at least 1 item
                $application->land_parcel_id = $farmer->landParcels->random()->id;
                $application->save();
            });
    }
}
