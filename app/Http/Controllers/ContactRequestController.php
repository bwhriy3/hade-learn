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
            ? $user->contactRequestsSent()->with(['tutorProfile.user', 'subject'])->latest()->get()
            : collect();

        $received = $user->tutorProfile
            ? $user->tutorProfile->contactRequests()->with(['student', 'subject'])->latest()->get()
            : collect();

        return view('contact-requests.index', compact('sent', 'received'));
    }

    public function store(Request $request, TutorProfile $tutorProfile, MatchingService $matching): RedirectResponse
    {
        abort_if(! $request->user()->hasRole('student'), 403);

        $data = $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $score = $matching->rank(collect([$tutorProfile]), $request->user())->first();

        ContactRequest::create([
            'student_id' => $request->user()->id,
            'tutor_profile_id' => $tutorProfile->id,
            'subject_id' => $data['subject_id'] ?? null,
            'message' => $data['message'] ?? null,
            'distance_score' => $score['breakdown']['distance'],
            'budget_score' => $score['breakdown']['budget'],
            'rating_score' => $score['breakdown']['rating'],
            'composite_score' => $score['score'],
        ]);

        return back()->with('status', 'Contact request sent. You will be notified once the tutor responds.');
    }

    public function respond(Request $request, ContactRequest $contactRequest): RedirectResponse
    {
        abort_if($contactRequest->tutorProfile->user_id !== $request->user()->id, 403);

        $data = $request->validate(['decision' => ['required', 'in:accepted,rejected']]);

        $contactRequest->update([
            'status' => $data['decision'],
            'responded_at' => now(),
        ]);

        return back()->with('status', 'Response saved.');
    }
}
