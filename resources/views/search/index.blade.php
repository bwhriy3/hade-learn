<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Find a tutor</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-md p-4">{{ session('status') }}</div>
            @endif

            <form method="GET" class="bg-white shadow-sm sm:rounded-lg p-4 grid grid-cols-2 md:grid-cols-5 gap-3 items-end">
                <div>
                    <x-input-label value="City" />
                    <select name="city_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Any</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(($filters['city_id'] ?? null) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label value="Subject" />
                    <select name="subject_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Any</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected(($filters['subject_id'] ?? null) == $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label value="Tutor type" />
                    <select name="tutor_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Any</option>
                        <option value="graduate" @selected(($filters['tutor_type'] ?? null) === 'graduate')>Graduate</option>
                        <option value="university_student" @selected(($filters['tutor_type'] ?? null) === 'university_student')>University student</option>
                    </select>
                </div>
                <div>
                    <x-input-label value="Level" />
                    <select name="level" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Any</option>
                        <option value="primary" @selected(($filters['level'] ?? null) === 'primary')>Primary</option>
                        <option value="secondary" @selected(($filters['level'] ?? null) === 'secondary')>Secondary</option>
                        <option value="high_school" @selected(($filters['level'] ?? null) === 'high_school')>High school</option>
                        <option value="university" @selected(($filters['level'] ?? null) === 'university')>University</option>
                    </select>
                </div>
                <div>
                    <x-input-label value="Max budget (TL/hr)" />
                    <x-text-input type="number" name="max_price" class="block mt-1 w-full" :value="$filters['max_price'] ?? ''" />
                </div>
                <div>
                    <x-primary-button class="w-full justify-center">Search</x-primary-button>
                </div>
            </form>

            <div class="grid gap-4">
                @forelse ($results as $row)
                    @php $tutor = $row['tutor']; @endphp
                    <div class="bg-white shadow-sm sm:rounded-lg p-5 flex justify-between items-start">
                        <div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('tutors.show', $tutor) }}" class="font-semibold text-lg hover:underline">{{ $tutor->user->name }}</a>
                                @if ($tutor->isVerified())
                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                                @endif
                                <span class="text-sm text-gray-500">{{ $tutor->city->name }}</span>
                            </div>
                            <p class="text-gray-600 mt-1">{{ Str::limit($tutor->bio, 160) }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $tutor->subjects->pluck('name')->join(', ') }} ·
                                {{ number_format($tutor->hourly_price, 0) }} TL/hr ·
                                ⭐ {{ number_format($tutor->avg_rating, 1) }} ({{ $tutor->review_count }})
                            </p>
                            @if ($row['score'] !== null)
                                <p class="text-xs text-indigo-600 mt-1">
                                    Match score: {{ number_format($row['score'] * 100, 0) }}%
                                    (location {{ $row['breakdown']['distance'] }}, budget {{ $row['breakdown']['budget'] }}, rating {{ $row['breakdown']['rating'] }})
                                </p>
                            @endif
                        </div>
                        @auth
                            @if (auth()->user()->hasRole('student'))
                                <form method="POST" action="{{ route('contact-requests.store', $tutor) }}" class="flex flex-col gap-2 w-40">
                                    @csrf
                                    @if ($tutor->subjects->isNotEmpty())
                                        <select name="subject_id" class="text-sm border-gray-300 rounded-md">
                                            <option value="">Any subject</option>
                                            @foreach ($tutor->subjects as $subject)
                                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <select name="level" class="text-sm border-gray-300 rounded-md">
                                        <option value="">Any level</option>
                                        <option value="primary">Primary</option>
                                        <option value="secondary">Secondary</option>
                                        <option value="high_school">High school</option>
                                        <option value="university">University</option>
                                    </select>
                                    <x-secondary-button class="justify-center">Request contact</x-secondary-button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @empty
                    <p class="text-gray-500">No tutors match your filters yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
