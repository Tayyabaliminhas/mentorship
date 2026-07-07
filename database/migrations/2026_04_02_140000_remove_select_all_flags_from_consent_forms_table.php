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
            if (Schema::hasColumn('consent_forms', 'select_all_classes')) {
                $table->dropColumn('select_all_classes');
            }

            if (Schema::hasColumn('consent_forms', 'select_all_students')) {
                $table->dropColumn('select_all_students');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consent_forms', function (Blueprint $table) {
            if (!Schema::hasColumn('consent_forms', 'select_all_classes')) {
                $table->boolean('select_all_classes')->default(false)->nullable();
            }

            if (!Schema::hasColumn('consent_forms', 'select_all_students')) {
                $table->boolean('select_all_students')->default(false)->nullable();
            }
        });
    }
};
