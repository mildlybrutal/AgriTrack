<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('land_parcels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->cascadeOnDelete();
            $table->string('survey_number')->index();
            $table->string('subdivision')->nullable();
            $table->string('village');
            $table->string('taluka');
            $table->string('district')->index();
            $table->string('state');
            $table->decimal('area_acres', 8, 3);
            $table->enum('land_type', ['irrigated', 'unirrigated', 'forest', 'wasteland']);
            $table->enum('ownership_type', ['owned', 'leased', 'shared']);
            $table->string('soil_type')->nullable();
            $table->enum('water_source', ['canal', 'well', 'borewell', 'rain_fed', 'other'])->nullable();
            $table->enum('crop_season', ['kharif', 'rabi', 'zaid', 'perennial'])->nullable();
            $table->string('current_crop')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('land_parcels');
    }
};
