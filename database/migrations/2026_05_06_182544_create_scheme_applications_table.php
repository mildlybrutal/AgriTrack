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
        Schema::create('scheme_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number')->unique();
            $table->foreignId('farmer_id')->constrained();
            $table->foreignId('scheme_id')->constrained();
            $table->foreignId('land_parcel_id')->nullable()->constrained();
            $table->date('applied_date')->index();
            $table->enum('status', ['pending', 'under_review', 'approved', 'rejected', 'disbursed'])->default('pending')->index();
            $table->text('status_remarks')->nullable();
            $table->decimal('benefit_disbursed_amount', 10, 2)->nullable();
            $table->date('disbursed_date')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users');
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
        Schema::dropIfExists('scheme_applications');
    }
};
