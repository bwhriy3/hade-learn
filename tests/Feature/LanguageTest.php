<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_is_the_default_and_the_choice_is_remembered(): void
    {
        $this->get('/search')->assertSee('Find a tutor');
        $this->withCookie('locale', 'xx')->get('/search')->assertOk()->assertSee('Find a tutor');
        $this->from('/search')->get('/language/tr')->assertRedirect('/search')->assertCookie('locale', 'tr');
        $this->withCookie('locale', 'tr')->get('/search')->assertSee('Öğretmen bul')->assertDontSee('Find a tutor');
        $this->withCookie('locale', 'ru')->get('/search')->assertSee('Найти репетитора');
        $this->get('/language/xx')->assertNotFound();
    }

    public function test_cities_and_form_errors_follow_the_language(): void
    {
        City::create(['name' => 'Nicosia']);

        $this->get('/register')->assertSee('Nicosia')->assertDontSee('Lefkoşa');
        $this->withCookie('locale', 'tr')->get('/register')->assertSee('Lefkoşa');
        $this->withCookie('locale', 'tr')->post('/register', ['password' => 'abc', 'password_confirmation' => 'abc'])
            ->assertSessionHasErrors(['password' => 'En az 8 karakter olmalı.']);
    }

    /** Every text used in the views and controllers must exist in both translation files. */
    public function test_no_translation_is_missing(): void
    {
        $keys = [...TutorProfile::LEVELS, ...TutorProfile::TYPES, 'Pending', 'Approved', 'Accepted', 'Rejected'];

        foreach ([...File::allFiles(resource_path('views')), ...File::allFiles(app_path())] as $file) {
            preg_match_all("/(?:__|trans_choice)\(\s*'((?:[^'\\\\]|\\\\.)*)'/", $file->getContents(), $matches);
            array_push($keys, ...$matches[1]);
        }

        foreach (['tr', 'ru'] as $locale) {
            $texts = json_decode(File::get(lang_path("$locale.json")), true, flags: JSON_THROW_ON_ERROR);
            $missing = array_filter(array_unique($keys), fn ($key) => ! isset($texts[$key]) && ! preg_match('/^(auth|legal)\./', $key));

            $this->assertSame([], array_values($missing), "Missing in $locale.json");
        }
    }

    public function test_legal_texts_have_the_same_sections_in_all_languages(): void
    {
        foreach (['tr', 'ru'] as $locale) {
            foreach (['terms', 'privacy'] as $page) {
                $this->assertSameSize(__("legal.$page.sections", [], 'en'), __("legal.$page.sections", [], $locale));
            }
        }

        $this->withCookie('locale', 'tr')->get('/privacy')->assertSee('Gizlilik Politikası')->assertSee('Çerezler');
        $this->get('/terms')->assertSee('Tüm hakları saklıdır.');
    }

    /** Opens every page in every language, so a broken view cannot reach the demo. */
    public function test_all_pages_open_in_all_languages(): void
    {
        $city = City::create(['name' => 'Nicosia', 'is_active' => true]);
        $subject = Subject::create(['name' => 'Physics', 'is_active' => true]);
        $student = User::factory()->create(['role' => 'student', 'city_id' => $city->id]);
        $tutor = User::factory()->create(['role' => 'tutor', 'phone' => '+905331234567']);
        $admin = User::factory()->create(['role' => 'admin']);
        $newTutor = User::factory()->create(['role' => 'tutor']);
        $profile = TutorProfile::create(['user_id' => $tutor->id, 'city_id' => $city->id, 'tutor_type' => 'graduate', 'bio' => 'Bio', 'hourly_price' => 300, 'status' => 'approved', 'is_active' => true]);
        $profile->subjects()->attach($subject->id, ['level' => 'primary']);
        TutorProfile::create(['user_id' => $admin->id, 'city_id' => $city->id, 'tutor_type' => 'university_student', 'bio' => 'Bio', 'hourly_price' => 300, 'status' => 'pending']);
        $student->contactRequestsSent()->create(['tutor_profile_id' => $profile->id, 'subject_id' => $subject->id, 'level' => 'primary', 'status' => 'accepted']);

        $pages = [
            [null, ['/', '/search', "/tutors/{$profile->id}", '/login', '/register', '/forgot-password', '/terms', '/privacy']],
            [$student, ['/', '/dashboard', '/search', "/tutors/{$profile->id}", '/contact-requests', '/profile']],
            [$tutor, ['/dashboard', '/tutor/profile', '/contact-requests', "/tutors/{$profile->id}"]],
            [$newTutor, ['/dashboard', '/tutor/profile']],
            [$admin, ['/admin', '/admin/tutor-approvals', '/admin/cities', '/admin/subjects']],
        ];

        foreach (['en', 'tr', 'ru'] as $locale) {
            foreach ($pages as [$user, $urls]) {
                $user ? $this->actingAs($user) : auth()->logout();
                foreach ($urls as $url) {
                    $response = $this->withCookie('locale', $locale)->get($url);
                    $this->assertSame(200, $response->status(), "$locale $url");
                }
            }
        }
    }
}
