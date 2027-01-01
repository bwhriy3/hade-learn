<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin CRUD for subjects (FR-44). */
class SubjectController extends Controller
{
    public function index(): View
    {
        return view('admin.subjects', ['subjects' => Subject::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80', 'unique:subjects,name']]);

        Subject::create($data);

        return back()->with('status', __('Subject added.'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:subjects,name,'.$subject->id],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $subject->update([
            'name' => $data['name'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', __('Subject updated.'));
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->tutorProfiles()->exists()) {
            return back()->withErrors(['form' => __('This subject is used by tutors, so it cannot be deleted. You can make it inactive instead.')]);
        }

        $subject->delete();

        return back()->with('status', __('Subject removed.'));
    }
}
