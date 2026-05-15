<?php

namespace Database\Factories;

use App\Models\SchemeApplication;
use App\Models\SchemeDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchemeDocument>
 */
class SchemeDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'scheme_application_id' => SchemeApplication::factory(),
            'document_type' => fake()->randomElement(['Aadhaar', 'Land Record', 'Bank Passbook']),
            'file_path' => 'documents/sample.pdf',
            'uploaded_by' => User::factory(),
        ];
    }
}
