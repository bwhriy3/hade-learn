<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin CRUD for cities (FR-44). */
class CityController extends Controller
{
    public function index(): View
    {
        return view('admin.cities', ['cities' => City::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60', 'unique:cities,name']]);

        City::create($data);

        return back()->with('status', __('City added.'));
    }

    public function update(Request $request, City $city): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:cities,name,'.$city->id],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $city->update([
            'name' => $data['name'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', __('City updated.'));
    }

    public function destroy(City $city): RedirectResponse
    {
        if ($city->tutorProfiles()->exists()) {
            return back()->withErrors(['form' => __('This city is used by tutors, so it cannot be deleted. You can make it inactive instead.')]);
        }

        $city->delete();

        return back()->with('status', __('City removed.'));
    }
}
