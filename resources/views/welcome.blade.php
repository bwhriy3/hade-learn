<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'HADE LEARN') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 text-gray-900">
        <header class="bg-white border-b">
            <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
                <span class="text-xl font-bold text-indigo-700">HADE LEARN</span>
                <nav class="flex items-center gap-4 text-sm">
                    <a href="{{ route('search.index') }}" class="text-gray-600 hover:text-gray-900">Find a tutor</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">Join HADE</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            <section class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <p class="text-indigo-600 font-semibold text-sm tracking-wide uppercase">A local tutoring community</p>
                    <h1 class="text-4xl font-bold mt-2">Find a trusted tutor in your city.</h1>
                    <p class="text-gray-600 mt-4">
                        HADE LEARN connects students and parents in Northern Cyprus with verified graduate and university-student
                        tutors — search by city and subject, and only share contact details once a tutor accepts your request.
                    </p>

                    <form method="GET" action="{{ route('search.index') }}" class="bg-white shadow-sm rounded-lg p-4 mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-1">
                            <label class="text-xs font-medium text-gray-500 uppercase">City</label>
                            <select name="city_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">Any city</option>
                                @foreach (\App\Models\City::where('is_active', true)->orderBy('name')->get() as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="text-xs font-medium text-gray-500 uppercase">Subject</label>
                            <select name="subject_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">Any subject</option>
                                @foreach (\App\Models\Subject::where('is_active', true)->orderBy('name')->get() as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-1 flex items-end">
                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-amber-500 text-white rounded-md text-sm font-semibold hover:bg-amber-600">
                                Find a tutor
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-8">
                    <h2 class="font-semibold text-lg mb-4">A simpler way to find support</h2>
                    <ol class="space-y-4 text-sm">
                        <li class="flex gap-3">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 font-semibold flex items-center justify-center">1</span>
                            <span><strong>Search.</strong> Choose a city and subject that fit your learning goals.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 font-semibold flex items-center justify-center">2</span>
                            <span><strong>Request.</strong> Ask a tutor to connect — contact details are shared only after acceptance.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 font-semibold flex items-center justify-center">3</span>
                            <span><strong>Learn.</strong> Meet locally and make steady progress at your own pace.</span>
                        </li>
                    </ol>
                </div>
            </section>
        </main>

        <footer class="border-t py-6 text-center text-sm text-gray-500">
            HADE LEARN &mdash; a city-based tutoring platform for Northern Cyprus.
        </footer>
    </body>
</html>
