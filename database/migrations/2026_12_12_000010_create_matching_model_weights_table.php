<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stores the coefficients of the adaptive logistic-regression matching model (FR-21).
 * A new row is inserted every time `php artisan matching:retrain` runs; the
 * MatchingService always reads the latest row. This is what makes the ranking
 * an AI component rather than a fixed-weight formula.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matching_model_weights', function (Blueprint $table) {
            $table->id();
            $table->decimal('intercept', 8, 5)->default(0);
            $table->decimal('weight_distance', 8, 5)->default(0.40);
            $table->decimal('weight_budget', 8, 5)->default(0.30);
            $table->decimal('weight_rating', 8, 5)->default(0.30);
            $table->unsignedInteger('training_samples')->default(0);
            $table->decimal('training_accuracy', 5, 4)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matching_model_weights');
    }
};
