<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** One review per student per tutor, only after an accepted contact request (FR-18). */
class ReviewController extends Controller
{
    public function store(Request $request, ContactRequest $contactRequest): RedirectResponse
    {
        abort_if($contactRequest->student_id !== $request->user()->id, 403);
        abort_if(! $contactRequest->isAccepted(), 403, 'You can only review a tutor after your contact request has been accepted.');

        if (Review::where('student_id', $request->user()->id)
            ->where('tutor_profile_id', $contactRequest->tutor_profile_id)
            ->exists()) {
            return back()->withErrors(['form' => __('You have already reviewed this tutor.')]);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = Review::create([
            'student_id' => $request->user()->id,
            'tutor_profile_id' => $contactRequest->tutor_profile_id,
            'contact_request_id' => $contactRequest->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        $profile = $contactRequest->tutorProfile;
        $newCount = $profile->review_count + 1;
        $newAvg = (($profile->avg_rating * $profile->review_count) + $review->rating) / $newCount;

        $profile->update(['review_count' => $newCount, 'avg_rating' => round($newAvg, 2)]);

        return back()->with('status', __('Thank you for your review.'));
    }
}
