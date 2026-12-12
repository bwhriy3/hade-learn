<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Contact request (FR-17, FR-18). Tutor's contact info is only revealed to the
 * requester once status = accepted. Also feeds the adaptive matching model
 * (accepted requests are a positive training signal).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tutor_profile_id')->constrained('tutor_profiles')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            // Snapshot of the matching inputs at request time, used later to retrain the model (FR-21 AI matching).
            $table->decimal('distance_score', 4, 3)->nullable();
            $table->decimal('budget_score', 4, 3)->nullable();
            $table->decimal('rating_score', 4, 3)->nullable();
            $table->decimal('composite_score', 4, 3)->nullable();

            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'tutor_profile_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
    }
};
