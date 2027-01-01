<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ $city ? __('Tutors: :city', ['city' => $city->label]) : __('Find a tutor') }}</h1>
    </x-slot>

    <div class="page max-w-6xl lg:grid lg:grid-cols-[17rem_1fr] lg:gap-6 lg:space-y-0 items-start">
        <form method="GET" class="card">
            <h2 class="card-title">{{ __('Filters') }}</h2>
            <div class="card-body grid sm:grid-cols-2 lg:grid-cols-1 gap-4">
                <div>
                    <x-input-label for="city_id" :value="__('City')" />
                    <x-select id="city_id" name="city_id" class="mt-1">
                        <option value="">{{ __('All cities') }}</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(($filters['city_id'] ?? null) == $city->id)>{{ $city->label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div>
                    <x-input-label for="subject" :value="__('Subject')" />
                    <x-text-input type="search" id="subject" name="subject" maxlength="60" autocomplete="off" class="mt-1" :placeholder="__('For example: Mathematics')" :value="$subjectText"/>
                </div>
                <div>
                    <x-input-label for="level" :value="__('Level')" />
                    <x-select id="level" name="level" class="mt-1">
                        <option value="">{{ __('All levels') }}</option>
                        <x-level-options :selected="$filters['level'] ?? null" />
                    </x-select>
                </div>
                <div>
                    <x-input-label for="tutor_type" :value="__('Tutor type')" />
                    <x-select id="tutor_type" name="tutor_type" class="mt-1">
                        <option value="">{{ __('All tutors') }}</option>
                        @foreach (\App\Models\TutorProfile::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['tutor_type'] ?? null) === $value)>{{ __($label) }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div>
                    <x-input-label for="max_price" :value="__('Your budget (TL per hour)')" />
                    <x-text-input type="number" min="1" max="99999" id="max_price" name="max_price" class="mt-1" :value="$filters['max_price'] ?? ''" />
                </div>
                <div class="flex lg:flex-col gap-2 items-end lg:items-stretch">
                    <x-primary-button class="flex-1">{{ __('Search') }}</x-primary-button>
                    <a href="{{ route('search.index') }}" class="btn btn-secondary">{{ __('Clear filters') }}</a>
                </div>
            </div>
        </form>

        <section class="space-y-4">
            @if ($showsOtherCities)
                <p class="rounded-md border border-amber-500 bg-amber-50 text-amber-900 px-4 py-3">{{ __('There is no suitable tutor in this city yet. These tutors are in other cities.') }}</p>
            @endif

            <p class="text-sm text-gray-700">
                @if ($subjects->isNotEmpty())
                    <span class="badge badge-gray mr-1">{{ $subjects->map->label->join(', ') }}</span>
                @endif
                <span class="font-semibold">{{ trans_choice(':count tutor found|:count tutors found', $results->count()) }}</span>
                · {{ __('Best match first') }}
            </p>

            @forelse ($results as $row)
                @php $tutor = $row['tutor']; @endphp
                <article class="card">
                    <div class="p-5 flex flex-col sm:flex-row gap-4">
                        <x-avatar :name="$tutor->user->name" class="w-14 h-14 text-lg" />
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-semibold"><a href="{{ route('tutors.show', $tutor) }}" class="hover:underline">{{ $tutor->user->name }}</a></h2>
                                @if ($tutor->isVerified())
                                    <x-verified-badge />
                                @endif
                            </div>
                            <p class="text-sm text-gray-600">{{ $tutor->city->label }} · {{ __(\App\Models\TutorProfile::TYPES[$tutor->tutor_type]) }}</p>
                            <p class="mt-2 text-gray-800">{{ Str::limit($tutor->bio, 160) }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($tutor->subjects as $subject)
                                    <span class="badge badge-gray">{{ $subject->label }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="sm:text-right sm:w-40 shrink-0 space-y-2">
                            <p class="text-lg font-bold">{{ __(':price TL / hour', ['price' => number_format($tutor->hourly_price, 0)]) }}</p>
                            <x-rating :tutor="$tutor" class="block text-sm" />
                            <a href="{{ route('tutors.show', $tutor) }}" class="btn btn-primary w-full">{{ __('View profile') }}</a>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 bg-gray-50 rounded-b-lg px-5 py-3 grid grid-cols-2 sm:grid-cols-4 gap-x-6 gap-y-2 text-sm">
                        <p class="font-semibold text-indigo-800">{{ __('Match: :score%', ['score' => number_format($row['score'] * 100, 0)]) }}</p>
                        @foreach (Arr::except(['distance' => __('Location'), 'budget' => __('Budget'), 'rating' => __('Rating')], $hiddenScores) as $key => $label)
                            @php $percent = (int) round($row['breakdown'][$key] * 100); @endphp
                            <div>
                                <p class="flex justify-between gap-2 text-gray-700"><span>{{ $label }}</span><span>{{ $percent }}%</span></p>
                                <div class="mt-1 h-1.5 rounded-full bg-gray-300 overflow-hidden"><div class="h-full bg-indigo-600" style="width: {{ $percent }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                </article>
            @empty
                <div class="card p-8 text-center">
                    @if ($subjectText !== '' && $subjects->isEmpty())
                        <p class="font-semibold">{{ __('We could not find a subject called “:text”.', ['text' => $subjectText]) }}</p>
                        <p class="hint">{{ __('Check the spelling or write another subject.') }}</p>
                    @else
                        <p class="font-semibold">{{ __('No tutors match these filters.') }}</p>
                        <p class="hint">{{ __('Try another city or a higher budget.') }}</p>
                    @endif
                    <a href="{{ route('search.index') }}" class="btn btn-secondary mt-4">{{ __('See all tutors') }}</a>
                </div>
            @endforelse
        </section>
    </div>
</x-app-layout>
