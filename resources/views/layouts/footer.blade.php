@php
    $user = auth()->user();
@endphp

<footer class="mt-8 bg-indigo-950 text-indigo-100 text-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="col-span-2 lg:col-span-1">
            <p class="flex items-center gap-2 text-lg font-bold text-white">
                <x-application-logo class="h-8 w-8" /> HADE LEARN
            </p>
            <p class="mt-3">{{ __('Private tutoring in Northern Cyprus') }}</p>
            <a href="{{ config('app.instagram_url') }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 rounded-md border border-indigo-400 px-3 py-2 font-semibold text-white hover:bg-indigo-900">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.2" cy="6.8" r="0.6" fill="currentColor" />
                </svg>
                {{ __('Follow us on Instagram') }}
            </a>
        </div>

        <nav class="col-span-2 sm:col-span-1" aria-label="{{ __('Tutors by city') }}">
            <h2 class="font-semibold text-white">{{ __('Tutors by city') }}</h2>
            <ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2">
                @foreach (\App\Models\City::options() as $footerCity)
                    <li><a href="{{ route('search.index', ['city_id' => $footerCity->id]) }}" class="hover:text-white hover:underline">{{ $footerCity->label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="font-semibold text-white">{{ __('For students') }}</h2>
            <ul class="mt-3 space-y-2">
                <li><a href="{{ route('search.index') }}" class="hover:text-white hover:underline">{{ __('Find a tutor') }}</a></li>
                <li><a href="{{ url('/') }}#how-it-works" class="hover:text-white hover:underline">{{ __('How it works') }}</a></li>
                @if ($user?->hasRole('student'))
                    <li><a href="{{ route('contact-requests.index') }}" class="hover:text-white hover:underline">{{ __('Contact requests') }}</a></li>
                @endif
            </ul>
        </div>

        @if (! $user || $user->hasRole('tutor'))
            <div>
                <h2 class="font-semibold text-white">{{ __('For tutors') }}</h2>
                <ul class="mt-3 space-y-2">
                    @if ($user)
                        <li><a href="{{ route('tutor.profile.edit') }}" class="hover:text-white hover:underline">{{ __('My tutor profile') }}</a></li>
                        <li><a href="{{ route('contact-requests.index') }}" class="hover:text-white hover:underline">{{ __('Contact requests') }}</a></li>
                    @else
                        <li><a href="{{ route('register', ['role' => 'tutor']) }}" class="hover:text-white hover:underline">{{ __('Register as a tutor') }}</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white hover:underline">{{ __('Log in') }}</a></li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
    <div class="border-t border-indigo-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap justify-between gap-x-6 gap-y-2">
            <p>© {{ date('Y') }} Hade Learn. {{ __('All rights reserved.') }}</p>
            <p class="flex flex-wrap gap-x-6 gap-y-2">
                <a href="{{ route('terms') }}" class="hover:text-white underline underline-offset-2">{{ __('Terms of Use') }}</a>
                <a href="{{ route('privacy') }}" class="hover:text-white underline underline-offset-2">{{ __('Privacy Policy') }}</a>
            </p>
        </div>
    </div>
</footer>
