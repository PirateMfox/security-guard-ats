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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            // Naka-connect ini sa Applicant table (D1 to D2 connection)
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->string('evaluator_name')->nullable(); // Pwede man foreignId kung may HR table ta
            $table->integer('score')->nullable();
            $table->text('remarks')->nullable();
            $table->string('evaluation_status'); // e.g. Passed, Failed, For Review
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
