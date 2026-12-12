<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Education level taught per subject (FR-09). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subject_tutor_profile', function (Blueprint $table) {
            $table->enum('level', ['primary', 'secondary', 'high_school', 'university'])
                ->default('secondary')
                ->after('subject_id');
        });
    }

    public function down(): void
    {
        Schema::table('subject_tutor_profile', function (Blueprint $table) {
            $table->dropColumn('level');
        });
    }
};
