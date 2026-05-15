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
        Schema::create('schemes', function (Blueprint $table) {
            $table->id();
            $table->string('scheme_code')->unique();
            $table->string('name');
            $table->text('description');
            $table->string('department');
            $table->text('eligibility_criteria');
            $table->decimal('benefit_amount', 10, 2)->nullable();
            $table->enum('benefit_type', ['cash', 'subsidy', 'insurance', 'equipment', 'training', 'other']);
            $table->date('application_start_date')->nullable();
            $table->date('application_end_date')->nullable();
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
        Schema::dropIfExists('schemes');
    }
};
