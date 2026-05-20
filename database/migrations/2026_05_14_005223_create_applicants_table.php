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
            $table->string('middle_name')->nullable(); 
            $table->string('last_name');
            $table->string('suffix')->nullable();
            
            // Additional Details
            $table->string('gender'); 
            $table->string('height'); 
            $table->string('weight'); 
            $table->string('license_number')->nullable(); 
            
            // =========================================================
            // MGA BAG-O NGA FIELDS PARA SA AUTOMATED SCREENING
            // =========================================================
            $table->string('education'); 
            $table->string('experience_years'); 
            $table->json('trainings')->nullable(); // JSON type kay array of checkboxes ini
            
            // =========================================================
            // MGA UPLOADS PARA SA PROOF/EVIDENCE (HR VERIFICATION)
            // =========================================================
            $table->string('proof_of_education')->nullable(); // Diploma / TOR
            $table->string('proof_of_experience')->nullable(); // Certificate of Employment (COE)
            $table->string('proof_of_trainings')->nullable(); // Training Certificates
            // =========================================================

            // Contact & Files
            $table->string('email')->unique();
            $table->string('contact_number');
            $table->string('resume_path')->nullable();
            $table->string('birth_certificate_path')->nullable(); // <--- GIDUGANG NATON INI DIRI BOSS!
            
            // Tracking Status
            $table->string('status')->default('Pending');

            // =========================================================
            // MGA GINDUGANG PARA SA UPGRADED DASHBOARD (MANUAL COMPLIANT)
            // =========================================================
            $table->text('remarks')->nullable(); // Mensahe ukon feedback halin sa HR
            
            // Interview & Assessment Schedule Tracking
            $table->date('interview_date')->nullable();
            $table->time('interview_time')->nullable();
            $table->string('interview_venue')->nullable();
            
            // Phase 2: Onboarding Requirements / 201 Files (Para kon HIRED na)
            $table->string('nbi_clearance')->nullable();
            $table->string('medical_certificate')->nullable();
            $table->string('neuro_exam')->nullable();
            // =========================================================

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