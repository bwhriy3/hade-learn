<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\TutorProfile;
use App\Services\MatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contact request lifecycle (FR-17, FR-18): a student sends a request, the
 * tutor accepts or rejects it, and only on acceptance is the tutor's contact
 * information revealed to the student.
 */
class ContactRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $sent = $user->hasRole('student')
            ? $user->contactRequestsSent()->with(['tutorProfile.user', 'subject', 'review'])->latest()->get()
            : collect();

        $received = $user->tutorProfile
            ? $user->tutorProfile->contactRequests()->with(['student', 'subject'])->latest()->get()
            : collect();

        // One review per tutor (FR-18): hide the form on a second request to the same tutor.
        $reviewedTutorIds = $user->reviewsGiven()->pluck('tutor_profile_id');

        return view('contact-requests.index', compact('sent', 'received', 'reviewedTutorIds'));
    }

    public function store(Request $request, TutorProfile $tutorProfile, MatchingService $matching): RedirectResponse
    {
        abort_if(! $request->user()->hasRole('student'), 403);
        abort_unless($tutorProfile->status === 'approved' && $tutorProfile->is_active, 404);

        $data = $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'level' => ['nullable', 'in:primary,secondary,high_school,university'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = $request->user();

        // BR-04: at most five pending requests at once.
        if ($student->contactRequestsSent()->where('status', 'pending')->count() >= 5) {
            return back()->withErrors(['form' => __('You can have at most 5 pending requests.')]);
        }

        // BR-05: cannot send a new request to a tutor while an earlier one is still pending.
        if ($student->contactRequestsSent()->where('tutor_profile_id', $tutorProfile->id)->where('status', 'pending')->exists()) {
            return back()->withErrors(['form' => __('You already have a pending request with this tutor.')]);
        }

        $score = $matching->rank(collect([$tutorProfile]), $student->city_id)->first();

        ContactRequest::create([
            'student_id' => $student->id,
            'tutor_profile_id' => $tutorProfile->id,
            'subject_id' => $data['subject_id'] ?? null,
            'level' => $data['level'] ?? null,
            'message' => $data['message'] ?? null,
            'distance_score' => $score['breakdown']['distance'],
            'budget_score' => $score['breakdown']['budget'],
            'rating_score' => $score['breakdown']['rating'],
            'composite_score' => $score['score'],
        ]);

        return back()->with('status', __('Your request was sent. You can follow the answer on the Contact requests page.'));
    }

    public function respond(Request $request, ContactRequest $contactRequest): RedirectResponse
    {
        abort_if($contactRequest->tutorProfile->user_id !== $request->user()->id, 403);
        abort_if($contactRequest->status !== 'pending', 403);

        $data = $request->validate(['decision' => ['required', 'in:accepted,rejected']]);

        $contactRequest->update([
            'status' => $data['decision'],
            'responded_at' => now(),
        ]);

        return back()->with('status', $data['decision'] === 'accepted'
            ? __('Request accepted. You can now see the contact details of the student.')
            : __('Request rejected.'));
    }
}
