<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tutor profile (FR-03, FR-04, FR-06, FR-09).
 * tutor_type=university_student requires an approved document before status can become 'approved'.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('city_id')->constrained('cities');
            $table->enum('tutor_type', ['graduate', 'university_student']);
            $table->text('bio');
            $table->string('university', 150)->nullable();
            $table->string('department', 150)->nullable();
            $table->decimal('hourly_price', 8, 2);
            $table->boolean('travels_other_cities')->default(false);
            $table->boolean('home_lessons')->default(false);
            $table->string('cv_path', 255)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_active')->default(true);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_profiles');
    }
};
