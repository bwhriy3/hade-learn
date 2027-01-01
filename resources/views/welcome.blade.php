@php
    $cities = \App\Models\City::options();
    $featuredTutors = \App\Models\TutorProfile::approvedAndActive()
        ->with(['user', 'city', 'subjects'])
        ->orderByDesc('avg_rating')
        ->take(3)
        ->get();
@endphp

<x-app-layout>
    <section class="bg-white border-b border-gray-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 lg:py-16">
            <h1 class="max-w-2xl text-3xl md:text-5xl font-bold leading-tight text-gray-900">{{ __('Find a private tutor in your city') }}</h1>
            <p class="max-w-2xl text-gray-700 mt-4 text-lg">{{ __('Compare prices, reviews and verified profiles. Your phone number is shared only after a request is accepted.') }}</p>

            <form method="GET" action="{{ route('search.index') }}" class="mt-8 border border-gray-400 rounded-lg bg-gray-50 p-4 grid sm:grid-cols-3 gap-4 items-end">
                <div>
                    <x-input-label for="city_id" :value="__('City')" />
                    <x-select id="city_id" name="city_id" class="mt-1">
                        <option value="">{{ __('All cities') }}</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div>
                    <x-input-label for="subject" :value="__('Subject')" />
                    <x-text-input type="search" id="subject" name="subject" maxlength="60" autocomplete="off" class="mt-1" :placeholder="__('For example: Mathematics')" />
                </div>
                <x-primary-button>{{ __('Search') }}</x-primary-button>
            </form>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-10">
        @if ($featuredTutors->isNotEmpty())
            <section>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="text-xl font-bold">{{ __('Highest rated tutors') }}</h2>
                    <a href="{{ route('search.index') }}" class="link text-sm">{{ __('See all tutors') }}</a>
                </div>
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach ($featuredTutors as $tutor)
                        <a href="{{ route('tutors.show', $tutor) }}" class="card p-4 hover:border-indigo-600 transition-colors">
                            <div class="flex items-center gap-3">
                                <x-avatar :name="$tutor->user->name" class="w-12 h-12" />
                                <div class="min-w-0">
                                    <p class="font-semibold truncate">{{ $tutor->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $tutor->city->label }}</p>
                                </div>
                            </div>
                            <p class="mt-3 text-sm text-gray-700">{{ $tutor->subjects->map->label->join(', ') }}</p>
                            <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap justify-between gap-2 text-sm">
                                <x-rating :tutor="$tutor" />
                                <span class="font-semibold">{{ __(':price TL / hour', ['price' => number_format($tutor->hourly_price, 0)]) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <section>
            <h2 id="how-it-works" class="text-xl font-bold mb-4">{{ __('How it works') }}</h2>
            <ol class="card grid md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-gray-300">
                @foreach ([
                    [__('Search'), __('Choose your city, subject and budget.')],
                    [__('Send a request'), __('Open a profile and ask the tutor for a lesson.')],
                    [__('Get in touch'), __('When the tutor accepts, you both see the phone number and email.')],
                ] as $i => [$title, $text])
                    <li class="p-5">
                        <h3 class="font-semibold">{{ $i + 1 }}. {{ $title }}</h3>
                        <p class="mt-1 text-sm text-gray-700">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        @guest
            <section class="card p-5 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-semibold">{{ __('Do you want to teach?') }}</h2>
                    <p class="text-sm text-gray-700 mt-1">{{ __('University students and graduates can create a tutor profile for free.') }}</p>
                </div>
                <a href="{{ route('register', ['role' => 'tutor']) }}" class="btn btn-secondary">{{ __('Register as a tutor') }}</a>
            </section>
        @endguest
    </div>
</x-app-layout>
