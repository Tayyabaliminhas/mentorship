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
        Schema::table('consent_forms', function (Blueprint $table) {
            $table->boolean('select_all_classes')->default(false)->after('to_date');
            $table->json('selected_classes')->nullable()->after('select_all_classes');
            $table->boolean('select_all_students')->default(false)->after('selected_classes');
            $table->json('selected_students')->nullable()->after('select_all_students');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consent_forms', function (Blueprint $table) {
            $table->dropColumn([
                'select_all_classes',
                'selected_classes',
                'select_all_students',
                'selected_students',
            ]);
        });
    }
};
