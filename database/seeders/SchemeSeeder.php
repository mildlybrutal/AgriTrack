<?php

namespace Database\Seeders;

use App\Models\Scheme;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchemeSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@agri.gov.in')->firstOrFail();

        collect($this->schemes())->each(fn (array $scheme) => Scheme::updateOrCreate(
            ['scheme_code' => $scheme['scheme_code']],
            [...$scheme, 'created_by' => $user->id],
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function schemes(): array
    {
        return [
            ['scheme_code' => 'PM-KISAN', 'name' => 'Pradhan Mantri Kisan Samman Nidhi', 'description' => 'Income support scheme for eligible landholding farmer families.', 'department' => 'Ministry of Agriculture & Farmers Welfare', 'eligibility_criteria' => 'Eligible landholding farmer families as per scheme guidelines.', 'benefit_amount' => 6000, 'benefit_type' => 'cash', 'application_start_date' => now()->subYear(), 'application_end_date' => null, 'is_active' => true],
            ['scheme_code' => 'PMFBY', 'name' => 'Pradhan Mantri Fasal Bima Yojana', 'description' => 'Crop insurance support against notified risks.', 'department' => 'Ministry of Agriculture & Farmers Welfare', 'eligibility_criteria' => 'Farmers growing notified crops in notified areas.', 'benefit_amount' => null, 'benefit_type' => 'insurance', 'application_start_date' => now()->subMonths(6), 'application_end_date' => now()->addMonths(6), 'is_active' => true],
            ['scheme_code' => 'KCC', 'name' => 'Kisan Credit Card', 'description' => 'Credit support for crop cultivation and allied activities.', 'department' => 'Department of Financial Services', 'eligibility_criteria' => 'Farmers, tenant farmers, oral lessees, and self-help groups.', 'benefit_amount' => null, 'benefit_type' => 'subsidy', 'application_start_date' => now()->subYear(), 'application_end_date' => null, 'is_active' => true],
            ['scheme_code' => 'PKVY', 'name' => 'Paramparagat Krishi Vikas Yojana', 'description' => 'Support for organic farming clusters and certification.', 'department' => 'Ministry of Agriculture & Farmers Welfare', 'eligibility_criteria' => 'Farmers participating in organic farming clusters.', 'benefit_amount' => 50000, 'benefit_type' => 'subsidy', 'application_start_date' => now()->subMonths(3), 'application_end_date' => now()->addMonths(9), 'is_active' => true],
            ['scheme_code' => 'SMAM', 'name' => 'Sub Mission on Agricultural Mechanization', 'description' => 'Assistance for farm mechanization and equipment access.', 'department' => 'Ministry of Agriculture & Farmers Welfare', 'eligibility_criteria' => 'Eligible farmers and farmer groups requiring mechanization support.', 'benefit_amount' => null, 'benefit_type' => 'equipment', 'application_start_date' => now()->subMonths(2), 'application_end_date' => now()->addMonths(10), 'is_active' => true],
        ];
    }
}
