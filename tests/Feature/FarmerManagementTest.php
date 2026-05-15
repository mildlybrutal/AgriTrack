<?php

use App\Models\Farmer;
use App\Models\Scheme;
use App\Models\SchemeApplication;
use App\Models\User;

it('allows an officer to create farmer land and scheme application records', function () {
    $officer = User::factory()->create();

    $this->actingAs($officer)
        ->post(route('farmers.store'), [
            'full_name' => 'Ramesh Patil',
            'father_name' => 'Vijay Patil',
            'date_of_birth' => '1984-05-12',
            'gender' => 'male',
            'category' => 'obc',
            'mobile' => '9876543210',
            'aadhaar_number' => '123456789012',
            'address_village' => 'Khed',
            'address_taluka' => 'Khed',
            'address_district' => 'Pune',
            'address_state' => 'Maharashtra',
            'address_pincode' => '411001',
        ])
        ->assertRedirect(route('farmers.index'));

    $farmer = Farmer::firstOrFail();

    $this->assertStringStartsWith('FMR-'.now()->format('Y').'-', $farmer->farmer_code);

    $this->actingAs($officer)
        ->post(route('farmers.land-parcels.store', $farmer), [
            'survey_number' => '101/2',
            'village' => 'Khed',
            'taluka' => 'Khed',
            'district' => 'Pune',
            'state' => 'Maharashtra',
            'area_acres' => '2.500',
            'land_type' => 'irrigated',
            'ownership_type' => 'owned',
        ])
        ->assertRedirect(route('farmers.show', $farmer));

    $scheme = Scheme::factory()->create(['created_by' => $officer->id]);

    $this->actingAs($officer)
        ->post(route('applications.store'), [
            'farmer_id' => $farmer->id,
            'scheme_id' => $scheme->id,
            'land_parcel_id' => $farmer->landParcels()->firstOrFail()->id,
            'applied_date' => now()->toDateString(),
        ])
        ->assertRedirect();

    $application = SchemeApplication::firstOrFail();

    expect($application->application_number)->toStartWith('APP-'.now()->format('Y').'-')
        ->and($application->status)->toBe('pending');
});
