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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('admission_id')->unique();
            $table->string('institute_name');
            $table->string('program');
            $table->string('academic_session');
            $table->string('name')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->enum('status', ['Pending', 'Completed', 'In Progress'])->default('Pending');
            $table->timestamps();
            
            // Indexes
            $table->index('institute_name');
            $table->index('program');
            $table->index('academic_session');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
