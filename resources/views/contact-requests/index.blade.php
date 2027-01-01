<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Contact requests') }}</h1>
    </x-slot>

    <div class="page max-w-4xl">
        @if (auth()->user()->hasRole('student'))
            <section class="card">
                <h2 class="card-title">{{ __('Requests I sent') }}</h2>
                @forelse ($sent as $request)
                    <div class="row space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold">{{ $request->tutorProfile->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ collect([$request->subject?->label, $request->level ? __(\App\Models\TutorProfile::LEVELS[$request->level]) : null])->filter()->join(' · ') }}</p>
                            </div>
                            <x-status-badge :status="$request->status" />
                        </div>

                        @if ($request->isAccepted())
                            <x-contact-details :user="$request->tutorProfile->user" />

                            @if (! $request->review && ! $reviewedTutorIds->contains($request->tutor_profile_id))
                                <form method="POST" action="{{ route('reviews.store', $request) }}" class="border border-gray-300 rounded-md p-4 grid sm:grid-cols-[9rem_1fr_auto] gap-3 items-end">
                                    @csrf
                                    <div>
                                        <x-input-label for="rating-{{ $request->id }}" :value="__('Your rating')" />
                                        <x-select id="rating-{{ $request->id }}" name="rating" class="mt-1">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <option value="{{ $i }}">{{ str_repeat('★', $i) }}</option>
                                            @endfor
                                        </x-select>
                                    </div>
                                    <div>
                                        <x-input-label for="comment-{{ $request->id }}" :value="__('Comment (optional)')" />
                                        <x-text-input id="comment-{{ $request->id }}" name="comment" maxlength="1000" class="mt-1" />
                                    </div>
                                    <x-primary-button>{{ __('Send review') }}</x-primary-button>
                                </form>
                            @elseif ($request->review)
                                <p class="text-sm text-gray-700">{{ __('Your review: :rating out of 5', ['rating' => $request->review->rating]) }}</p>
                            @endif
                        @endif
                    </div>
                @empty
                    <div class="card-body">
                        <p class="text-gray-600">{{ __('You have not sent any requests yet.') }}</p>
                        <a href="{{ route('search.index') }}" class="btn btn-primary mt-3">{{ __('Find a tutor') }}</a>
                    </div>
                @endforelse
            </section>
        @endif

        @if (auth()->user()->hasRole('tutor'))
            <section class="card">
                <h2 class="card-title">{{ __('Requests I received') }}</h2>
                @forelse ($received as $request)
                    <div class="row space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-semibold">{{ $request->student->name }}</p>
                                <p class="text-sm text-gray-600">{{ collect([$request->subject?->label, $request->level ? __(\App\Models\TutorProfile::LEVELS[$request->level]) : null])->filter()->join(' · ') }}</p>
                                @if ($request->message)
                                    <p class="mt-2 text-gray-800 break-words">{{ $request->message }}</p>
                                @endif
                            </div>
                            @if ($request->status === 'pending')
                                <div class="flex gap-2">
                                    @foreach (['accepted' => 'btn-primary', 'rejected' => 'btn-secondary'] as $decision => $style)
                                        <form method="POST" action="{{ route('contact-requests.respond', $request) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="decision" value="{{ $decision }}">
                                            <button class="btn {{ $style }}">{{ $decision === 'accepted' ? __('Accept') : __('Reject') }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            @else
                                <x-status-badge :status="$request->status" />
                            @endif
                        </div>
                        @if ($request->isAccepted())
                            <x-contact-details :user="$request->student" />
                        @endif
                    </div>
                @empty
                    <p class="card-body text-gray-600">{{ __('You have not received any requests yet.') }}</p>
                @endforelse
            </section>
        @endif
    </div>
</x-app-layout>
