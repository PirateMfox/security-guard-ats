<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // HR Admin nga nag-obra sang action
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade'); // Ang aplikante nga na-apektuhan
            $table->string('action'); // Halimbawa: "Changed status from Pending to Hired"
            $table->timestamps(); // Maga-record sang Date & Time
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
