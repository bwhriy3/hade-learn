<?php

namespace App\Services;

use App\Models\MatchingModelWeight;
use App\Models\TutorProfile;
use Illuminate\Support\Collection;

/**
 * Ranks tutors for a given student using three normalized signals:
 *   - distance:  1.0 if same city as the student, else a lower constant (no lat/lng in scope)
 *   - budget:    how close the tutor's hourly price is to the student's stated budget
 *   - rating:    Bayesian-smoothed average rating (m=5), so a 5.0 from one review
 *                does not outrank a 4.7 from fifty reviews
 *
 * The three signals are combined with weights that are NOT hardcoded: they come
 * from the latest row in matching_model_weights, produced by a logistic regression
 * trained on real outcomes (accepted contact requests + the review that followed)
 * via `php artisan matching:retrain`. This is what makes the ranking adaptive/AI
 * rather than a static formula — see docs/reports for the comparison against
 * directory-style competitors that only filter and sort.
 */
class MatchingService
{
    private const BAYESIAN_M = 5;
    private const BAYESIAN_PRIOR = 3.5;
    private const SAME_CITY_SCORE = 1.0;
    private const OTHER_CITY_SCORE = 0.35;

    public function __construct(private readonly MatchingModelWeight $weights = new MatchingModelWeight()) {}

    /**
     * $cityId is the student's city when known (logged-in student) or the city chosen
     * in the search filters for a guest; either way ranking works without a user account.
     *
     * @param  Collection<int, TutorProfile>  $tutors
     * @return Collection<int, array{tutor: TutorProfile, score: float, breakdown: array}>
     */
    public function rank(Collection $tutors, ?int $cityId, ?float $budget = null): Collection
    {
        $model = MatchingModelWeight::current();

        return $tutors
            ->map(function (TutorProfile $tutor) use ($cityId, $budget, $model) {
                $distance = $this->distanceScore($tutor, $cityId);
                $budgetScore = $this->budgetScore($tutor, $budget);
                $rating = $this->bayesianRating($tutor) / 5;

                $score = $this->sigmoid(
                    $model->intercept
                    + $model->weight_distance * $distance
                    + $model->weight_budget * $budgetScore
                    + $model->weight_rating * $rating
                );

                return [
                    'tutor' => $tutor,
                    'score' => round($score, 4),
                    'breakdown' => [
                        'distance' => round($distance, 3),
                        'budget' => round($budgetScore, 3),
                        'rating' => round($rating, 3),
                    ],
                ];
            })
            ->sortByDesc('score')
            ->values();
    }

    public function distanceScore(TutorProfile $tutor, ?int $cityId): float
    {
        if (! $cityId || ! $tutor->city_id) {
            return self::OTHER_CITY_SCORE;
        }

        return $tutor->city_id === $cityId ? self::SAME_CITY_SCORE : self::OTHER_CITY_SCORE;
    }

    public function budgetScore(TutorProfile $tutor, ?float $budget): float
    {
        if (! $budget || $budget <= 0) {
            return 0.5;
        }

        $price = (float) $tutor->hourly_price;

        if ($price <= $budget) {
            return 1.0;
        }

        $overshoot = ($price - $budget) / $budget;

        return max(0.0, 1 - $overshoot);
    }

    /** Bayesian average: (m * prior + n * avg) / (m + n). Protects low-review tutors from extreme scores. */
    public function bayesianRating(TutorProfile $tutor): float
    {
        $n = $tutor->review_count;
        $avg = (float) $tutor->avg_rating;

        return (self::BAYESIAN_M * self::BAYESIAN_PRIOR + $n * $avg) / (self::BAYESIAN_M + $n);
    }

    private function sigmoid(float $z): float
    {
        return 1 / (1 + exp(-$z));
    }
}
