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
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->string('farmer_code')->unique();
            $table->string('full_name');
            $table->string('father_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->enum('category', ['general', 'obc', 'sc', 'st'])->index();
            $table->string('mobile', 10)->index();
            $table->string('aadhaar_number', 12)->unique()->nullable();
            $table->string('email')->nullable();
            $table->string('photo')->nullable();
            $table->string('address_village');
            $table->string('address_taluka');
            $table->string('address_district')->index();
            $table->string('address_state');
            $table->string('address_pincode');
            $table->string('bank_account_number')->nullable();
            $table->string('bank_ifsc')->nullable();
            $table->string('bank_name')->nullable();
            $table->boolean('is_active')->default(true)->index();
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
        Schema::dropIfExists('farmers');
    }
};
