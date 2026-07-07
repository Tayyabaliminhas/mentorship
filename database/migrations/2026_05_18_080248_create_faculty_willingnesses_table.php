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
        Schema::create('faculty_willingnesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentorship_program_id')->constrained('mentorship_programs')->cascadeOnDelete();
            $table->string('title');
            $table->date('from_date');
            $table->date('to_date');
            $table->string('assign_to')->default('select_all');
            $table->json('selected_designations')->nullable();
            $table->json('selected_employees')->nullable();
            $table->json('submitted_employees')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['from_date', 'to_date']);
            $table->index('assign_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculty_willingnesses');
    }
};
