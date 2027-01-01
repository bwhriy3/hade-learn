<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\ContactRequest;
use App\Models\Review;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates the administrator account, reference data (cities/subjects), and a
     * small set of demo tutors with contact-request/review history so the
     * adaptive matching model (php artisan matching:retrain) has something to learn from.
     * Passwords are read from .env (SEED_ADMIN_PASSWORD, SEED_DEMO_PASSWORD).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@hadelearn.test')],
            ['name' => 'HADE LEARN Admin', 'role' => 'admin', 'password' => Hash::make(env('SEED_ADMIN_PASSWORD')), 'email_verified_at' => now()]
        );

        $cities = collect(['Nicosia', 'Kyrenia', 'Famagusta', 'Güzelyurt', 'Iskele', 'Lefke'])
            ->map(fn ($name) => City::updateOrCreate(['name' => $name]));

        $subjects = collect(['Mathematics', 'Physics', 'Chemistry', 'English', 'Turkish', 'Biology'])
            ->map(fn ($name) => Subject::updateOrCreate(['name' => $name]));

        $student = User::updateOrCreate(
            ['email' => 'student@hadelearn.test'],
            ['name' => 'Ayşe Demir', 'role' => 'student', 'city_id' => $cities[0]->id, 'phone' => '+905330000001', 'password' => Hash::make(env('SEED_DEMO_PASSWORD')), 'email_verified_at' => now()]
        );

        // [name, email, type, city index, price, target average, number of reviews, [subject index => level]]
        $tutorSeeds = [
            ['Mehmet Kaya', 'tutor@hadelearn.test', 'graduate', 0, 400, 4.8, 12, [0 => 'high_school', 1 => 'high_school']],
            ['Zeynep Arslan', 'zeynep.tutor@hadelearn.test', 'university_student', 0, 250, 4.2, 5, [0 => 'secondary', 3 => 'secondary']],
            ['Can Öztürk', 'can.tutor@hadelearn.test', 'graduate', 1, 600, 3.6, 8, [1 => 'university', 2 => 'high_school']],
            ['Elif Yıldız', 'elif.tutor@hadelearn.test', 'university_student', 0, 300, 4.9, 20, [3 => 'secondary', 5 => 'high_school']],
        ];

        $bios = [
            'Mehmet Kaya' => 'I teach maths and physics to high school students. We start with the topics you find difficult, then solve exam questions together.',
            'Zeynep Arslan' => 'I am a university student. I help secondary school students with maths and English homework and prepare short exercises for every lesson.',
            'Can Öztürk' => 'I teach physics and chemistry for the university entrance exam and first-year university courses. Lessons are based on past exam questions.',
            'Elif Yıldız' => 'I am a university student. I teach English and biology with simple examples and a short review at the end of each lesson.',
        ];

        $comments = [
            'Very patient and explains clearly.',
            'Lessons were well prepared.',
            'My child enjoys the lessons.',
            'Helpful before the exam.',
            null,
            'Always on time.',
            null,
            'Good, but lessons sometimes felt rushed.',
        ];

        // Extra demo students so every tutor's review count is backed by real review rows.
        $maxReviews = max(array_column($tutorSeeds, 6));
        $reviewers = collect([$student]);
        for ($k = 1; $k < $maxReviews; $k++) {
            $reviewers->push(User::updateOrCreate(
                ['email' => "demo.student{$k}@hadelearn.test"],
                ['name' => "Demo Student {$k}", 'role' => 'student', 'city_id' => $cities[$k % $cities->count()]->id, 'password' => Hash::make(env('SEED_DEMO_PASSWORD')), 'email_verified_at' => now()]
            ));
        }

        foreach ($tutorSeeds as $i => [$name, $email, $type, $cityIndex, $price, $targetAvg, $reviewCount, $subjectLevels]) {
            $tutorUser = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'role' => 'tutor', 'city_id' => $cities[$cityIndex]->id, 'phone' => '+90542000000'.($i + 1), 'password' => Hash::make(env('SEED_DEMO_PASSWORD')), 'email_verified_at' => now()]
            );

            $profile = TutorProfile::updateOrCreate(
                ['user_id' => $tutorUser->id],
                [
                    'city_id' => $cities[$cityIndex]->id,
                    'tutor_type' => $type,
                    'bio' => $bios[$name],
                    'hourly_price' => $price,
                    'status' => 'approved',
                    'is_active' => true,
                    'approved_at' => now(),
                ]
            );

            $profile->subjects()->sync(
                collect($subjectLevels)->mapWithKeys(fn ($level, $index) => [$subjects[$index]->id => ['level' => $level]])->all()
            );

            // Integer star ratings whose mean is as close as possible to the target average.
            $total = (int) round($targetAvg * $reviewCount);
            $base = intdiv($total, $reviewCount);
            $ratings = array_merge(
                array_fill(0, $total - $base * $reviewCount, $base + 1),
                array_fill(0, $reviewCount - ($total - $base * $reviewCount), $base)
            );

            foreach ($reviewers->take($reviewCount)->values() as $r => $reviewer) {
                // Accepted contact request first: reviews are only allowed after acceptance (BR rule).
                $request = ContactRequest::updateOrCreate(
                    ['student_id' => $reviewer->id, 'tutor_profile_id' => $profile->id],
                    [
                        'subject_id' => $subjects[array_key_first($subjectLevels)]->id,
                        'status' => 'accepted',
                        'distance_score' => $reviewer->city_id === $profile->city_id ? 1.0 : 0.35,
                        'budget_score' => max(0, 1 - $price / 1000),
                        'rating_score' => $targetAvg / 5,
                        'composite_score' => 0.5,
                        'responded_at' => now(),
                    ]
                );

                Review::updateOrCreate(
                    ['student_id' => $reviewer->id, 'tutor_profile_id' => $profile->id],
                    ['contact_request_id' => $request->id, 'rating' => $ratings[$r], 'comment' => $comments[($r + $i) % count($comments)]]
                );
            }

            // The cached figures on the profile always come from the review rows themselves.
            $profile->update([
                'review_count' => $profile->reviews()->count(),
                'avg_rating' => round((float) $profile->reviews()->avg('rating'), 2),
            ]);
        }
    }
}
