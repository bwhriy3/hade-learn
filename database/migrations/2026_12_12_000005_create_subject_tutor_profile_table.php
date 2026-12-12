<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pivot: which subjects a tutor teaches (FR-03). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_tutor_profile', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_profile_id')->constrained('tutor_profiles')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['tutor_profile_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_tutor_profile');
    }
};
