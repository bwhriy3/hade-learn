<x-app-layout>
    <div class="page max-w-6xl">
        <a href="{{ route('search.index') }}" class="link text-sm">← {{ __('Back to search') }}</a>

        <div class="lg:grid lg:grid-cols-[1fr_20rem] lg:gap-6 space-y-6 lg:space-y-0 items-start">
            <div class="space-y-6">
                <section class="card">
                    <div class="card-body flex flex-col sm:flex-row gap-4">
                        <x-avatar :name="$tutor->user->name" class="w-16 h-16 text-xl" />
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-2xl font-bold">{{ $tutor->user->name }}</h1>
                                @if ($tutor->isVerified())
                                    <x-verified-badge />
                                @endif
                            </div>
                            <p class="text-gray-600 mt-1">{{ $tutor->city->label }} · {{ __(\App\Models\TutorProfile::TYPES[$tutor->tutor_type]) }}</p>
                            @if ($tutor->university)
                                <p class="text-gray-600">{{ collect([$tutor->university, $tutor->department])->filter()->join(', ') }}</p>
                            @endif
                            <p class="text-gray-800 mt-4 whitespace-pre-line break-words">{{ $tutor->bio }}</p>
                        </div>
                    </div>
                    <dl class="border-t border-gray-300 px-5 py-4 space-y-3 text-sm">
                        <div>
                            <dt class="font-semibold">{{ __('Subjects') }}</dt>
                            <dd class="mt-2 flex flex-wrap gap-2">
                                @foreach ($tutor->subjects as $subject)
                                    <span class="badge badge-gray">{{ $subject->label }} · {{ __(\App\Models\TutorProfile::LEVELS[$subject->pivot->level] ?? 'All levels') }}</span>
                                @endforeach
                            </dd>
                        </div>
                        @if ($tutor->home_lessons || $tutor->travels_other_cities)
                            <div>
                                <dt class="font-semibold">{{ __('Lessons') }}</dt>
                                <dd class="mt-1 text-gray-700">{{ collect([$tutor->home_lessons ? __('Gives lessons at your home') : null, $tutor->travels_other_cities ? __('Travels to other cities') : null])->filter()->join(' · ') }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <section class="card">
                    <h2 class="card-title">{{ __('Reviews') }}</h2>
                    @forelse ($tutor->reviews as $review)
                        <div class="row">
                            <p class="text-sm"><span class="font-semibold">{{ $review->student->name }}</span> <span class="ml-2 text-amber-500" role="img" aria-label="{{ $review->rating }}/5">{{ str_repeat('★', $review->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span></p>
                            @if ($review->comment)
                                <p class="text-gray-700 mt-1 break-words">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="card-body text-gray-600">{{ __('No reviews yet') }}</p>
                    @endforelse
                </section>
            </div>

            <aside class="card">
                <div class="card-body border-b border-gray-300">
                    <p class="text-2xl font-bold">{{ __(':price TL / hour', ['price' => number_format($tutor->hourly_price, 0)]) }}</p>
                    <x-rating :tutor="$tutor" class="block mt-1 text-sm" />
                </div>
                <div class="card-body">
                    @guest
                        <p class="text-sm text-gray-700">{{ __('Log in as a student or parent to send a request.') }}</p>
                        <a href="{{ route('login') }}" class="btn btn-primary w-full mt-3">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary w-full mt-2">{{ __('Register') }}</a>
                    @elseif (! auth()->user()->hasRole('student'))
                        <p class="text-sm text-gray-700">{{ __('Only student and parent accounts can send requests.') }}</p>
                    @elseif ($hasPendingRequest)
                        <p class="text-sm text-gray-700">{{ __('You sent a request. The tutor has not answered yet.') }}</p>
                        <a href="{{ route('contact-requests.index') }}" class="btn btn-secondary w-full mt-3">{{ __('See my requests') }}</a>
                    @else
                        <form method="POST" action="{{ route('contact-requests.store', $tutor) }}" class="space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="subject_id" :value="__('Subject')" />
                                <x-select id="subject_id" name="subject_id" class="mt-1" required>
                                    <option value="">{{ __('Choose a subject') }}</option>
                                    @foreach ($tutor->subjects as $subject)
                                        <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->label }}</option>
                                    @endforeach
                                </x-select>
                                <x-input-error :messages="$errors->get('subject_id')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="level" :value="__('Level')" />
                                <x-select id="level" name="level" class="mt-1" required>
                                    <option value="">{{ __('Choose a level') }}</option>
                                    <x-level-options :selected="old('level')" />
                                </x-select>
                                <x-input-error :messages="$errors->get('level')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="message" :value="__('Message (optional)')" />
                                <textarea id="message" name="message" rows="3" maxlength="1000" class="field mt-1">{{ old('message') }}</textarea>
                                <x-input-error :messages="$errors->get('message')" class="mt-1" />
                            </div>
                            <x-primary-button class="w-full">{{ __('Send a request') }}</x-primary-button>
                            <p class="hint">{{ __('Your phone and email are shown to the tutor only if they accept.') }}</p>
                        </form>
                    @endguest
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
