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
    private const BUDGET_TOLERANCE = 1.25;

    public function __invoke(Request $request, MatchingService $matching): View
    {
        $query = TutorProfile::approvedAndActive()->with(['city', 'subjects', 'user']);

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->integer('city_id'));
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('subjects', function ($q) use ($request) {
                $q->where('subjects.id', $request->integer('subject_id'));
                if ($request->filled('level')) {
                    $q->where('subject_tutor_profile.level', $request->string('level'));
                }
            });
        }

        if ($request->filled('tutor_type')) {
            $query->where('tutor_type', $request->string('tutor_type'));
        }

        // The budget is a soft limit: tutors up to 25% above it stay in the list, and the
        // matching score lowers their budget component (see MatchingService::budgetScore).
        if ($request->filled('max_price')) {
            $query->where('hourly_price', '<=', $request->float('max_price') * self::BUDGET_TOLERANCE);
        }

        if ($request->filled('min_rating')) {
            $query->where('avg_rating', '>=', $request->float('min_rating'));
        }

        $tutors = $query->get();

        // Ranking works for guests too: use the logged-in student's city, or the
        // city chosen in the search filters when there is no account yet (FR-21).
        $cityId = $request->user()?->city_id ?? $request->integer('city_id') ?: null;
        $ranked = $matching->rank($tutors, $cityId, $request->float('max_price') ?: null);

        return view('search.index', [
            'results' => $ranked,
            'cities' => City::where('is_active', true)->orderBy('name')->get(),
            'subjects' => Subject::where('is_active', true)->orderBy('name')->get(),
            'filters' => $request->only(['city_id', 'subject_id', 'tutor_type', 'max_price', 'min_rating', 'level']),
        ]);
    }
}
