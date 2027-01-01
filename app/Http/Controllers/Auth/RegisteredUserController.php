<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register', [
            'cities' => City::options(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => PhoneNumber::normalize($request->string('phone')),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/\pL.*\pL/u'],
            'email' => ['required', 'string', 'email:filter', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Admin accounts are never created through public registration (FR-05)
            'role' => ['required', 'in:student,tutor'],
            'city_id' => ['required', Rule::exists('cities', 'id')->where('is_active', true)],
            // Shared only with the other side of an accepted contact request. Required for tutors,
            // because a parent who is accepted needs a number to call.
            'phone' => ['nullable', 'required_if:role,tutor', 'string', 'regex:'.PhoneNumber::PATTERN, 'unique:'.User::class],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'city_id' => $request->city_id,
            'phone' => $request->phone,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
