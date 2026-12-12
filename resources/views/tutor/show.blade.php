<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tutor profile</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold">{{ $tutor->user->name }}</h1>
                    @if ($tutor->isVerified())
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                    @endif
                </div>
                <p class="text-gray-500 mt-1">
                    {{ $tutor->city->name }} · {{ $tutor->tutor_type === 'graduate' ? 'Graduate tutor' : 'University student' }}
                </p>
                <p class="text-gray-700 mt-4">{{ $tutor->bio }}</p>

                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach ($tutor->subjects as $subject)
                        <span class="bg-indigo-50 text-indigo-700 text-xs font-medium px-2 py-1 rounded">
                            {{ $subject->name }} ({{ str_replace('_', ' ', $subject->pivot->level) }})
                        </span>
                    @endforeach
                </div>

                <div class="flex items-center justify-between mt-6 pt-4 border-t">
                    <p class="text-sm text-gray-500">
                        ⭐ {{ number_format($tutor->avg_rating, 1) }} ({{ $tutor->review_count }} reviews)
                    </p>
                    <p class="text-xl font-semibold">{{ number_format($tutor->hourly_price, 0) }} TL / hour</p>
                </div>

                @auth
                    @if (auth()->user()->hasRole('student'))
                        <form method="POST" action="{{ route('contact-requests.store', $tutor) }}" class="mt-4 flex flex-wrap items-end gap-2">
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
                            <x-primary-button>Request contact</x-primary-button>
                        </form>
                    @endif
                @else
                    <p class="text-sm text-gray-500 mt-4">
                        <a href="{{ route('login') }}" class="underline">Log in</a> as a student to request contact.
                    </p>
                @endauth
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Reviews</h3>
                @forelse ($tutor->reviews as $review)
                    <div class="border-b last:border-0 py-3">
                        <p class="text-sm font-medium">{{ $review->student->name }} · ⭐ {{ $review->rating }}</p>
                        @if ($review->comment)
                            <p class="text-sm text-gray-600 mt-1">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No reviews yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
