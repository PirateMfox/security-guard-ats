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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Personal Info
            $table->string('first_name');
            $table->string('middle_name')->nullable(); // Gindugang
            $table->string('last_name');
            $table->string('suffix')->nullable();
            
            // Additional Details
            $table->string('gender'); // Gindugang
            $table->string('height'); // Gindugang
            $table->string('weight'); // Gindugang
            $table->string('license_number')->nullable(); // Gindugang
            
            // Contact & Files
            $table->string('email')->unique();
            $table->string('contact_number');
            $table->string('resume_path')->nullable();
            
            // Tracking
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
