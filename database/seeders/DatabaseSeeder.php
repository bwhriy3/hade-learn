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

        $cities = collect(['Lefkoşa', 'Girne', 'Gazimağusa', 'Güzelyurt', 'İskele'])
            ->map(fn ($name) => City::updateOrCreate(['name' => $name]));

        $subjects = collect(['Matematik', 'Fizik', 'Kimya', 'İngilizce', 'Türkçe', 'Biyoloji'])
            ->map(fn ($name) => Subject::updateOrCreate(['name' => $name]));

        $student = User::updateOrCreate(
            ['email' => 'student@hadelearn.test'],
            ['name' => 'Ayşe Demir', 'role' => 'student', 'city_id' => $cities[0]->id, 'password' => Hash::make(env('SEED_DEMO_PASSWORD')), 'email_verified_at' => now()]
        );

        $tutorSeeds = [
            ['Mehmet Kaya', 'tutor@hadelearn.test', 'graduate', 0, 400, 4.8, 12],
            ['Zeynep Arslan', 'zeynep.tutor@hadelearn.test', 'university_student', 0, 250, 4.2, 5],
            ['Can Öztürk', 'can.tutor@hadelearn.test', 'graduate', 1, 600, 3.6, 8],
            ['Elif Yıldız', 'elif.tutor@hadelearn.test', 'university_student', 0, 300, 4.9, 20],
        ];

        foreach ($tutorSeeds as [$name, $email, $type, $cityIndex, $price, $rating, $reviewCount]) {
            $tutorUser = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'role' => 'tutor', 'city_id' => $cities[$cityIndex]->id, 'password' => Hash::make(env('SEED_DEMO_PASSWORD')), 'email_verified_at' => now()]
            );

            $profile = TutorProfile::updateOrCreate(
                ['user_id' => $tutorUser->id],
                [
                    'city_id' => $cities[$cityIndex]->id,
                    'tutor_type' => $type,
                    'bio' => "{$name}, {$price} TL/saat özel ders veriyor.",
                    'hourly_price' => $price,
                    'status' => 'approved',
                    'is_active' => true,
                    'avg_rating' => $rating,
                    'review_count' => $reviewCount,
                    'approved_at' => now(),
                ]
            );

            $profile->subjects()->sync($subjects->random(2)->pluck('id'));

            // Synthetic accepted contact request + review so the matching model has training rows.
            $request = ContactRequest::updateOrCreate(
                ['student_id' => $student->id, 'tutor_profile_id' => $profile->id, 'subject_id' => $subjects[0]->id],
                [
                    'status' => 'accepted',
                    'distance_score' => $cityIndex === 0 ? 1.0 : 0.4,
                    'budget_score' => max(0, 1 - $price / 1000),
                    'rating_score' => $rating / 5,
                    'composite_score' => 0.5,
                    'responded_at' => now(),
                ]
            );

            Review::updateOrCreate(
                ['student_id' => $student->id, 'tutor_profile_id' => $profile->id],
                ['contact_request_id' => $request->id, 'rating' => (int) round($rating)]
            );
        }
    }
}
