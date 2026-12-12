<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Services\MatchingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Public tutor search with filtering (FR-13, FR-14, FR-15) and AI-ranked results (FR-21). */
class SearchController extends Controller
{
    public function __invoke(Request $request, MatchingService $matching): View
    {
        $query = TutorProfile::approvedAndActive()->with(['city', 'subjects', 'user']);

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->integer('city_id'));
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('subjects', fn ($q) => $q->where('subjects.id', $request->integer('subject_id')));
        }

        if ($request->filled('tutor_type')) {
            $query->where('tutor_type', $request->string('tutor_type'));
        }

        if ($request->filled('max_price')) {
            $query->where('hourly_price', '<=', $request->float('max_price'));
        }

        if ($request->filled('min_rating')) {
            $query->where('avg_rating', '>=', $request->float('min_rating'));
        }

        $tutors = $query->get();

        $user = $request->user();
        $ranked = $user
            ? $matching->rank($tutors, $user, $request->float('max_price') ?: null)
            : $tutors->map(fn ($t) => ['tutor' => $t, 'score' => null, 'breakdown' => null]);

        return view('search.index', [
            'results' => $ranked,
            'cities' => City::where('is_active', true)->orderBy('name')->get(),
            'subjects' => Subject::where('is_active', true)->orderBy('name')->get(),
            'filters' => $request->only(['city_id', 'subject_id', 'tutor_type', 'max_price', 'min_rating']),
        ]);
    }
}
