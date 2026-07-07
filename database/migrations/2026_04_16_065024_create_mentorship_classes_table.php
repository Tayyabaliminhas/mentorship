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
        Schema::create('mentorship_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('program');
            $table->string('academic_session');
            $table->timestamps();

            $table->unique(['program', 'academic_session']);
            $table->index('program');
            $table->index('academic_session');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentorship_classes');
    }
};
