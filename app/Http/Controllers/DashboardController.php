<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Role-specific landing page shown right after login. */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.index');
        }

        if ($user->hasRole('tutor')) {
            $profile = $user->tutorProfile()->with('documents')->first();
            $pendingRequests = $profile ? $profile->contactRequests()->where('status', 'pending')->count() : 0;

            return view('dashboard.tutor', compact('profile', 'pendingRequests'));
        }

        $sentRequests = $user->contactRequestsSent()->with('tutorProfile.user')->latest()->take(5)->get();
        $acceptedCount = $user->contactRequestsSent()->where('status', 'accepted')->count();

        return view('dashboard.student', compact('sentRequests', 'acceptedCount'));
    }
}
