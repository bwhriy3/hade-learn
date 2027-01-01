<?php

use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TutorApprovalController;
use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TutorProfileController;
use Illuminate\Support\Facades\Route;

// Language switcher (English, Turkish, Russian)
Route::get('/language/{locale}', \App\Http\Controllers\LocaleController::class)->name('locale');

Route::get('/', function () {
    return view('welcome');
});

Route::view('/terms', 'legal.show', ['page' => 'terms'])->name('terms');
Route::view('/privacy', 'legal.show', ['page' => 'privacy'])->name('privacy');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

// Search and public tutor profile: open to guests. Results are ranked for guests too,
// using the city chosen in the filters (logged-in users: their own city).
Route::get('/search', SearchController::class)->name('search.index');
Route::get('/tutors/{tutorProfile}', [TutorProfileController::class, 'show'])->name('tutors.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tutor self-service profile + document upload (FR-03, FR-04, FR-06, FR-09)
    Route::middleware('role:tutor')->group(function () {
        Route::get('/tutor/profile', [TutorProfileController::class, 'edit'])->name('tutor.profile.edit');
        Route::put('/tutor/profile', [TutorProfileController::class, 'update'])->name('tutor.profile.update');
    });

    // Contact requests (FR-17, FR-18)
    Route::get('/contact-requests', [ContactRequestController::class, 'index'])->name('contact-requests.index');
    Route::post('/tutors/{tutorProfile}/contact-requests', [ContactRequestController::class, 'store'])
        ->middleware('role:student')->name('contact-requests.store');
    Route::patch('/contact-requests/{contactRequest}', [ContactRequestController::class, 'respond'])
        ->middleware('role:tutor')->name('contact-requests.respond');

    // Reviews (FR-18)
    Route::post('/contact-requests/{contactRequest}/review', [ReviewController::class, 'store'])
        ->middleware('role:student')->name('reviews.store');
});

// Administrator area (FR-05, FR-44): only users with the admin role
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Language switcher (English, Turkish, Russian)
Route::get('/language/{locale}', \App\Http\Controllers\LocaleController::class)->name('locale');

Route::get('/', function () {
        return view('admin.index', [
            'counts' => \App\Models\User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
        ]);
    })->name('index');

    Route::get('/tutor-approvals', [TutorApprovalController::class, 'index'])->name('tutor-approvals.index');
    Route::post('/tutor-profiles/{tutorProfile}/approve', [TutorApprovalController::class, 'approveProfile'])->name('tutor-profiles.approve');
    Route::post('/tutor-profiles/{tutorProfile}/reject', [TutorApprovalController::class, 'rejectProfile'])->name('tutor-profiles.reject');
    Route::get('/tutor-profiles/{tutorProfile}/cv', [TutorApprovalController::class, 'viewCv'])->name('tutor-profiles.cv');
    Route::get('/documents/{document}/view', [TutorApprovalController::class, 'viewDocument'])->name('documents.view');
    Route::post('/documents/{document}/approve', [TutorApprovalController::class, 'approveDocument'])->name('documents.approve');
    Route::post('/documents/{document}/reject', [TutorApprovalController::class, 'rejectDocument'])->name('documents.reject');

    // City / subject management (FR-44)
    Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
    Route::post('/cities', [CityController::class, 'store'])->name('cities.store');
    Route::patch('/cities/{city}', [CityController::class, 'update'])->name('cities.update');
    Route::delete('/cities/{city}', [CityController::class, 'destroy'])->name('cities.destroy');

    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::patch('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
});

require __DIR__.'/auth.php';
