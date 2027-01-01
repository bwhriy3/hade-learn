<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Admin verification workflow (FR-04, FR-05, FR-44): approve/reject tutor profiles and their documents. */
class TutorApprovalController extends Controller
{
    public function index(): View
    {
        $pendingProfiles = TutorProfile::where('status', 'pending')->with(['user', 'city', 'documents'])->latest()->get();
        $pendingDocuments = Document::where('status', 'pending')->with('tutorProfile.user')->latest()->get();

        return view('admin.tutor-approvals', compact('pendingProfiles', 'pendingDocuments'));
    }

    public function approveProfile(Request $request, TutorProfile $tutorProfile): RedirectResponse
    {
        if ($tutorProfile->tutor_type === 'university_student') {
            $hasDocument = $tutorProfile->documents()->whereIn('status', ['pending', 'approved'])->exists();

            if (! $hasDocument) {
                return back()->withErrors(['form' => __('This tutor has not uploaded a student document, so the profile cannot be approved yet.')]);
            }
        }

        $tutorProfile->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('status', __('The profile of :name was approved.', ['name' => $tutorProfile->user->name]));
    }

    public function rejectProfile(Request $request, TutorProfile $tutorProfile): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);

        $tutorProfile->update(['status' => 'rejected', 'rejection_reason' => $data['rejection_reason']]);

        return back()->with('status', __('The profile of :name was rejected.', ['name' => $tutorProfile->user->name]));
    }

    /** Streams the uploaded file so an admin can inspect it before approving (documents live on the private disk). */
    public function viewDocument(Document $document)
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->response($document->file_path, $document->original_name);
    }

    public function viewCv(TutorProfile $tutorProfile)
    {
        abort_if(! $tutorProfile->cv_path || ! Storage::disk('local')->exists($tutorProfile->cv_path), 404);

        return Storage::disk('local')->response($tutorProfile->cv_path);
    }

    public function approveDocument(Request $request, Document $document): RedirectResponse
    {
        $document->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', __('Document approved.'));
    }

    public function rejectDocument(Request $request, Document $document): RedirectResponse
    {
        $data = $request->validate(['admin_note' => ['required', 'string', 'max:500']]);

        $document->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_note' => $data['admin_note'],
        ]);

        return back()->with('status', __('Document rejected.'));
    }
}
