<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\ContactRequest;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** The demo path: request, accept, contact details, review. */
class RequestFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private User $tutor;

    private TutorProfile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        $city = City::create(['name' => 'Nicosia', 'is_active' => true]);
        $this->student = User::factory()->create(['role' => 'student', 'city_id' => $city->id]);
        $this->tutor = User::factory()->create(['role' => 'tutor', 'phone' => '+905331234567']);
        $this->profile = TutorProfile::create(['user_id' => $this->tutor->id, 'city_id' => $city->id, 'tutor_type' => 'graduate', 'bio' => 'Bio', 'hourly_price' => 300, 'status' => 'approved', 'is_active' => true]);
    }

    public function test_contact_details_and_review_are_available_only_after_acceptance(): void
    {
        $this->actingAs($this->student)->post(route('contact-requests.store', $this->profile))->assertSessionHasNoErrors();
        $request = ContactRequest::firstOrFail();

        $this->get("/tutors/{$this->profile->id}")->assertDontSee('+90 533 123 45 67');
        $this->get('/contact-requests')->assertDontSee('+90 533 123 45 67');
        $this->post(route('contact-requests.store', $this->profile))->assertSessionHasErrors('form');

        $this->actingAs($this->tutor)->patch(route('contact-requests.respond', $request), ['decision' => 'accepted']);

        $this->actingAs($this->student)->get('/contact-requests')->assertSee('+90 533 123 45 67')->assertSee('Send review');
        $this->post(route('reviews.store', $request), ['rating' => 5])->assertSessionHasNoErrors();
        $this->post(route('reviews.store', $request), ['rating' => 1])->assertSessionHasErrors('form');
        $this->get('/contact-requests')->assertDontSee('Send review');
    }

    public function test_deleting_an_account_also_deletes_the_uploaded_files(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('tutor-cvs/cv.pdf', 'x');
        Storage::disk('local')->put('tutor-documents/id.pdf', 'x');
        $this->profile->forceFill(['cv_path' => 'tutor-cvs/cv.pdf'])->save();
        $this->profile->documents()->create(['type' => 'student_certificate', 'file_path' => 'tutor-documents/id.pdf', 'original_name' => 'id.pdf']);

        $this->actingAs($this->tutor)->delete('/profile', ['password' => 'password'])->assertRedirect('/');

        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->assertNull(User::find($this->tutor->id));
    }

    /** These buttons used to be type="button", so the browser never sent the form. */
    public function test_form_buttons_submit_the_form(): void
    {
        $this->blade('<x-secondary-button>Save</x-secondary-button>')->assertSee('type="submit"', false);
        $this->blade('<x-secondary-button type="button">Cancel</x-secondary-button>')->assertSee('type="button"', false);
    }

    public function test_a_city_or_subject_in_use_cannot_be_deleted(): void
    {
        $subject = Subject::create(['name' => 'Physics', 'is_active' => true]);
        $this->profile->subjects()->attach($subject->id, ['level' => 'primary']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->delete(route('admin.cities.destroy', City::first()))->assertSessionHasErrors('form');
        $this->delete(route('admin.subjects.destroy', $subject))->assertSessionHasErrors('form');
        $this->assertSame([1, 1], [City::count(), Subject::count()]);
    }
}
