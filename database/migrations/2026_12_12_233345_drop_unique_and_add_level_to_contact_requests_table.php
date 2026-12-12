<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The original unique(student_id, tutor_profile_id, subject_id) constraint made it
 * impossible to send a new request to the same tutor after an earlier one was
 * rejected. Request limits (max 5 pending, no duplicate pending request to the
 * same tutor) are now enforced in ContactRequestController instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->dropUnique(['student_id', 'tutor_profile_id', 'subject_id']);
            $table->enum('level', ['primary', 'secondary', 'high_school', 'university'])->nullable()->after('subject_id');
        });
    }

    public function down(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->dropColumn('level');
            $table->unique(['student_id', 'tutor_profile_id', 'subject_id']);
        });
    }
};
