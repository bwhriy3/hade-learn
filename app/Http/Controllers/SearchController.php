<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\TutorProfile;
use App\Services\MatchingService;
use App\Support\SubjectFinder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Public tutor search with filtering (FR-13, FR-14, FR-15) and AI-ranked results (FR-21). */
class SearchController extends Controller
{
    private const BUDGET_TOLERANCE = 1.25;

    public function __invoke(Request $request, MatchingService $matching): View
    {
        $query = TutorProfile::approvedAndActive()->with(['city', 'subjects', 'user']);

        // The subject is typed, in any of the site languages.
        $subjectText = Str::limit(trim($request->string('subject')), 60, '');
        $subjects = $subjectText === '' ? collect() : SubjectFinder::find($subjectText);

        if ($subjectText !== '' || $request->filled('level')) {
            $query->whereHas('subjects', function ($q) use ($request, $subjectText, $subjects) {
                if ($subjectText !== '') {
                    $q->whereIn('subjects.id', $subjects->pluck('id'));
                }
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

        $cities = City::options();
        $city = $cities->firstWhere('id', $request->integer('city_id'));
        $tutors = $city ? (clone $query)->where('city_id', $city->id)->get() : $query->get();

        // Nobody in the chosen city: show the others, the nearest ones are ranked first.
        $showsOtherCities = $city && $tutors->isEmpty() && ($tutors = $query->get())->isNotEmpty();

        // Ranking works for guests too: use the city chosen in the search
        // filters, or the city of the logged-in student (FR-21).
        $cityId = $city?->id ?? $request->user()?->city_id;
        $ranked = $matching->rank($tutors, $cityId, $request->float('max_price') ?: null);

        return view('search.index', [
            'results' => $ranked,
            // Without a city or a budget these parts of the score are only neutral values, so they are not shown.
            'hiddenScores' => array_keys(array_filter(['distance' => ! $cityId, 'budget' => ! $request->filled('max_price')])),
            'cities' => $cities,
            'city' => $city,
            'showsOtherCities' => $showsOtherCities,
            'subjectText' => $subjectText,
            'subjects' => $subjects,
            'filters' => $request->only(['city_id', 'tutor_type', 'max_price', 'min_rating', 'level']),
        ]);
    }
}
