<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'HADE LEARN') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-gray-900">
        @php
            $avatarColors = ['bg-indigo-100 text-indigo-700', 'bg-amber-100 text-amber-700', 'bg-emerald-100 text-emerald-700', 'bg-rose-100 text-rose-700'];
            $featuredTutors = \App\Models\TutorProfile::approvedAndActive()
                ->with(['user', 'city', 'subjects'])
                ->orderByDesc('avg_rating')
                ->take(3)
                ->get();
        @endphp

        <header class="bg-white border-b">
            <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <span class="relative inline-flex w-7 h-7">
                        <span class="absolute left-0 w-5 h-5 rounded-full bg-indigo-700"></span>
                        <span class="absolute right-0 w-5 h-5 rounded-full bg-amber-500"></span>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-indigo-900">HADE LEARN</span>
                </a>
                <nav class="hidden sm:flex items-center gap-6 text-sm text-gray-600">
                    <a href="{{ route('search.index') }}" class="hover:text-gray-900">Explore tutors</a>
                    <a href="#how-it-works" class="hover:text-gray-900">How it works</a>
                </nav>
                <div class="flex items-center gap-4 text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-700 text-white rounded-md text-sm font-semibold hover:bg-indigo-800">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Sign in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-indigo-700 text-white rounded-md text-sm font-semibold hover:bg-indigo-800">Join HADE</a>
                    @endauth
                </div>
            </div>
        </header>

        <section class="bg-gray-50">
            <div class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-indigo-700 font-semibold text-xs tracking-wider uppercase">A local tutoring community</p>
                    <h1 class="text-4xl md:text-5xl font-bold mt-3 leading-tight text-gray-900">
                        Find a trusted tutor in your city.
                    </h1>
                    <p class="text-gray-600 mt-4 text-lg">
                        Personal lessons, local insight and the right support for your next step — all in one place.
                    </p>

                    <form method="GET" action="{{ route('search.index') }}" class="bg-white shadow-sm rounded-xl p-3 mt-8 flex flex-col sm:flex-row gap-2">
                        <select name="city_id" class="flex-1 border-0 bg-transparent text-sm focus:ring-0 px-2 py-2">
                            <option value="">City</option>
                            @foreach (\App\Models\City::where('is_active', true)->orderBy('name')->get() as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                        <div class="hidden sm:block w-px bg-gray-200"></div>
                        <select name="subject_id" class="flex-1 border-0 bg-transparent text-sm focus:ring-0 px-2 py-2">
                            <option value="">Subject</option>
                            @foreach (\App\Models\Subject::where('is_active', true)->orderBy('name')->get() as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 bg-amber-500 text-white rounded-lg text-sm font-semibold hover:bg-amber-600 whitespace-nowrap">
                            Find a tutor
                        </button>
                    </form>
                </div>

                <div class="relative">
                    <div class="aspect-[4/3] rounded-2xl bg-gradient-to-br from-indigo-700 to-indigo-900 flex items-center justify-center">
                        <span class="relative inline-flex w-20 h-20">
                            <span class="absolute left-0 w-14 h-14 rounded-full bg-white/90"></span>
                            <span class="absolute right-0 w-14 h-14 rounded-full bg-amber-400"></span>
                        </span>
                    </div>
                    <div class="absolute -bottom-6 left-6 right-6 sm:right-auto sm:w-72 bg-white rounded-xl shadow-lg p-4">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wide">A little local encouragement</p>
                        <div class="flex items-center justify-between mt-1">
                            <p class="font-medium text-gray-900">&ldquo;Maths finally makes sense.&rdquo;</p>
                            <span class="shrink-0 ml-2 text-xs font-semibold bg-amber-100 text-amber-700 rounded-full px-2 py-0.5">4.9 ★</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($featuredTutors->isNotEmpty())
            <section class="max-w-6xl mx-auto px-6 py-16">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Good people, great teachers.</h2>
                        <p class="text-gray-500 text-sm mt-1">A few of the local tutors families are learning with.</p>
                    </div>
                    <a href="{{ route('search.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900 whitespace-nowrap">See all tutors &rarr;</a>
                </div>
                <div class="grid sm:grid-cols-3 gap-4">
                    @foreach ($featuredTutors as $i => $tutor)
                        <a href="{{ route('tutors.show', $tutor) }}" class="bg-gray-50 hover:bg-gray-100 rounded-lg p-4 flex items-center gap-3 transition">
                            <span class="shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-semibold {{ $avatarColors[$i % count($avatarColors)] }}">
                                {{ collect(explode(' ', $tutor->user->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->join('') }}
                            </span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-gray-900 truncate">{{ $tutor->user->name }}</p>
                                    @if ($tutor->isVerified())
                                        <span class="shrink-0 bg-green-100 text-green-800 text-[11px] font-semibold px-1.5 py-0.5 rounded">Verified</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 truncate">{{ $tutor->subjects->first()?->name }} · {{ $tutor->city->name }}</p>
                                <p class="text-sm font-medium text-gray-700">{{ number_format($tutor->hourly_price, 0) }} TL/hr</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="how-it-works" class="bg-gray-50">
            <div class="max-w-6xl mx-auto px-6 py-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">A simpler way to find support</h2>
                <div class="grid sm:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold">1</span>
                        <h3 class="font-semibold mt-3">Search</h3>
                        <p class="text-sm text-gray-500 mt-1">Choose a city and subject that fit your learning goals.</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold">2</span>
                        <h3 class="font-semibold mt-3">Request</h3>
                        <p class="text-sm text-gray-500 mt-1">Ask a tutor to connect. You only share contact details after acceptance.</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold">3</span>
                        <h3 class="font-semibold mt-3">Learn</h3>
                        <p class="text-sm text-gray-500 mt-1">Meet locally, set your pace and make steady progress.</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t">
            <div class="max-w-6xl mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-gray-500">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                    Local team reviews every tutor
                </span>
                <span>Nicosia · Kyrenia · Famagusta · Morphou</span>
            </div>
        </footer>
    </body>
</html>
