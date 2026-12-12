<?php

namespace App\Console\Commands;

use App\Models\ContactRequest;
use App\Models\MatchingModelWeight;
use Illuminate\Console\Command;

/**
 * Trains the tutor-matching logistic regression from real platform outcomes.
 *
 * Label: 1 if the contact request was accepted and (when a review exists) the
 * review rating was >= 4; 0 if rejected or accepted-but-poorly-reviewed.
 * Features: distance_score, budget_score, rating_score captured on the
 * contact_requests row at the time the request was made.
 *
 * This is what turns the 0.40/0.30/0.30 matching formula from a fixed rule
 * into a model that keeps adapting to what actually leads to a good match on
 * this platform — run it periodically (e.g. weekly via the scheduler) as more
 * contact requests and reviews accumulate.
 */
class RetrainMatchingModel extends Command
{
    protected $signature = 'matching:retrain {--epochs=500} {--lr=0.1}';

    protected $description = 'Retrain the adaptive tutor-matching logistic regression from contact request + review outcomes';

    public function handle(): int
    {
        $rows = ContactRequest::query()
            ->whereNotNull('distance_score')
            ->whereNotNull('budget_score')
            ->whereNotNull('rating_score')
            ->whereIn('status', ['accepted', 'rejected'])
            ->with('review')
            ->get();

        if ($rows->count() < 4) {
            $this->warn("Only {$rows->count()} usable contact requests found — need at least 4 to train. Keeping existing weights.");

            return self::SUCCESS;
        }

        $samples = $rows->map(function (ContactRequest $r) {
            $label = $r->status === 'accepted' && (! $r->review || $r->review->rating >= 4) ? 1 : 0;

            return [
                'x' => [(float) $r->distance_score, (float) $r->budget_score, (float) $r->rating_score],
                'y' => $label,
            ];
        });

        [$intercept, $weights] = $this->trainLogisticRegression(
            $samples,
            epochs: (int) $this->option('epochs'),
            lr: (float) $this->option('lr')
        );

        $accuracy = $this->evaluate($samples, $intercept, $weights);

        MatchingModelWeight::create([
            'intercept' => $intercept,
            'weight_distance' => $weights[0],
            'weight_budget' => $weights[1],
            'weight_rating' => $weights[2],
            'training_samples' => $samples->count(),
            'training_accuracy' => $accuracy,
        ]);

        $this->info(sprintf(
            'Trained on %d samples. accuracy=%.2f%% intercept=%.4f w_distance=%.4f w_budget=%.4f w_rating=%.4f',
            $samples->count(),
            $accuracy * 100,
            $intercept,
            $weights[0],
            $weights[1],
            $weights[2]
        ));

        return self::SUCCESS;
    }

    /**
     * Plain gradient-descent logistic regression (no external ML dependency needed for 3 features).
     *
     * @return array{0: float, 1: array{0: float, 1: float, 2: float}}
     */
    private function trainLogisticRegression($samples, int $epochs, float $lr): array
    {
        $n = $samples->count();
        $intercept = 0.0;
        $weights = [0.40, 0.30, 0.30]; // start from the original fixed-weight formula

        for ($epoch = 0; $epoch < $epochs; $epoch++) {
            $gradIntercept = 0.0;
            $gradWeights = [0.0, 0.0, 0.0];

            foreach ($samples as $sample) {
                $z = $intercept
                    + $weights[0] * $sample['x'][0]
                    + $weights[1] * $sample['x'][1]
                    + $weights[2] * $sample['x'][2];

                $prediction = 1 / (1 + exp(-$z));
                $error = $prediction - $sample['y'];

                $gradIntercept += $error;
                foreach ($sample['x'] as $i => $xi) {
                    $gradWeights[$i] += $error * $xi;
                }
            }

            $intercept -= $lr * $gradIntercept / $n;
            foreach ($weights as $i => $w) {
                $weights[$i] -= $lr * $gradWeights[$i] / $n;
            }
        }

        return [$intercept, $weights];
    }

    private function evaluate($samples, float $intercept, array $weights): float
    {
        $correct = 0;

        foreach ($samples as $sample) {
            $z = $intercept
                + $weights[0] * $sample['x'][0]
                + $weights[1] * $sample['x'][1]
                + $weights[2] * $sample['x'][2];

            $predicted = (1 / (1 + exp(-$z))) >= 0.5 ? 1 : 0;

            if ($predicted === $sample['y']) {
                $correct++;
            }
        }

        return $samples->count() > 0 ? $correct / $samples->count() : 0.0;
    }
}
