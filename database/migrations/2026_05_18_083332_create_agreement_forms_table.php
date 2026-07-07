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
        Schema::create('agreement_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentorship_program_id')->constrained('mentorship_programs')->cascadeOnDelete();
            $table->foreignId('faculty_willingness_id')->constrained('faculty_willingnesses')->cascadeOnDelete();
            $table->string('title');
            $table->date('from_date');
            $table->date('to_date');
            $table->json('selected_programs')->nullable();
            $table->json('selected_employees')->nullable();
            $table->json('selected_classes')->nullable();
            $table->json('selected_students')->nullable();
            $table->json('submitted_students')->nullable();
            $table->string('xlsx_file_path')->nullable();
            $table->string('email_csv_file_path')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['from_date', 'to_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreement_forms');
    }
};
