<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Document;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Tutor self-service profile management (FR-03, FR-04, FR-06, FR-09).
 * University-student tutors must upload a verification document before an
 * admin can approve their profile (see Admin\TutorApprovalController).
 */
class TutorProfileController extends Controller
{
    /** Public tutor profile page, without contact details (FR-14). */
    public function show(Request $request, TutorProfile $tutorProfile): View
    {
        abort_unless($tutorProfile->status === 'approved' && $tutorProfile->is_active, 404);

        return view('tutor.show', [
            'tutor' => $tutorProfile->load(['user', 'city', 'subjects', 'reviews.student']),
            // Shown instead of the form while the student waits for an answer.
            'hasPendingRequest' => (bool) $request->user()?->contactRequestsSent()
                ->where('tutor_profile_id', $tutorProfile->id)->where('status', 'pending')->exists(),
        ]);
    }

    public function edit(Request $request): View
    {
        $profile = $request->user()->tutorProfile()->with(['subjects', 'documents'])->first();

        return view('tutor.profile', [
            'profile' => $profile,
            'cities' => City::options(),
            'subjects' => Subject::options(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['phone' => PhoneNumber::normalize($request->string('phone'))]);

        $data = $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            // Stored on the user; revealed to the student only after the tutor accepts a request.
            'phone' => ['required', 'string', 'regex:'.PhoneNumber::PATTERN, Rule::unique(User::class)->ignore($request->user()->id)],
            'tutor_type' => ['required', 'in:graduate,university_student'],
            'bio' => ['required', 'string', 'max:2000'],
            'university' => ['nullable', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'hourly_price' => ['required', 'numeric', 'min:1', 'max:99999'],
            'travels_other_cities' => ['sometimes', 'boolean'],
            'home_lessons' => ['sometimes', 'boolean'],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => ['exists:subjects,id'],
            'levels' => ['array'],
            'levels.*' => ['in:primary,secondary,high_school,university'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'verification_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $request->user()->update(['phone' => $data['phone']]);

        $profile = $request->user()->tutorProfile ?? new TutorProfile(['user_id' => $request->user()->id]);

        $profile->fill([
            'city_id' => $data['city_id'],
            'tutor_type' => $data['tutor_type'],
            'bio' => $data['bio'],
            'university' => $data['university'] ?? null,
            'department' => $data['department'] ?? null,
            'hourly_price' => $data['hourly_price'],
            'travels_other_cities' => $request->boolean('travels_other_cities'),
            'home_lessons' => $request->boolean('home_lessons'),
            // Every edit goes back to the admin, also after a rejection (FR-04/FR-44 integrity).
            'status' => 'pending',
            'rejection_reason' => null,
            // Tutor can temporarily hide their own profile from search results (FR-13).
            'is_active' => $profile->exists ? $request->boolean('is_active') : true,
        ]);

        if ($request->hasFile('cv')) {
            if ($profile->cv_path) {
                Storage::disk('local')->delete($profile->cv_path);
            }
            $profile->cv_path = $request->file('cv')->store('tutor-cvs', 'local');
        }

        $profile->save();

        // Education level per subject (FR-09).
        $levels = $request->input('levels', []);
        $syncData = [];
        foreach ($data['subjects'] as $subjectId) {
            $syncData[$subjectId] = ['level' => $levels[$subjectId] ?? 'secondary'];
        }
        $profile->subjects()->sync($syncData);

        if ($request->hasFile('verification_document')) {
            $file = $request->file('verification_document');

            Document::create([
                'tutor_profile_id' => $profile->id,
                'type' => 'student_certificate',
                'file_path' => $file->store('tutor-documents', 'local'),
                'original_name' => $file->getClientOriginalName(),
                'status' => 'pending',
            ]);
        }

        return redirect()->route('tutor.profile.edit')
            ->with('status', __('Profile saved. An administrator will check it before it appears in the search results.'));
    }
}
