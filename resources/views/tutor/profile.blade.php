<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="page-title">{{ __('My tutor profile') }}</h1>
            @if ($profile)
                <x-status-badge :status="$profile->status" />
                @if ($profile->isVerified())
                    <x-verified-badge />
                @endif
            @endif
        </div>
    </x-slot>

    <div class="page max-w-4xl">
        @if ($profile?->status === 'rejected' && $profile->rejection_reason)
            <div class="rounded-md border border-red-500 bg-red-50 text-red-900 px-4 py-3">
                <p class="font-semibold">{{ __('Your profile was rejected.') }}</p>
                <p class="mt-1">{{ __('Reason: :reason', ['reason' => $profile->rejection_reason]) }}</p>
                <p class="mt-1 text-sm">{{ __('Correct your profile and save it to send it to the administrator again.') }}</p>
            </div>
        @endif

        @if ($errors->any() && ! $errors->has('form'))
            <p role="alert" class="rounded-md border border-red-500 bg-red-50 text-red-900 px-4 py-3">{{ __('The profile was not saved. Please check the fields marked in red.') }}</p>
        @endif

        <form method="POST" action="{{ route('tutor.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="card">
                <h2 class="card-title">{{ __('About you') }}</h2>
                <div class="card-body grid sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="tutor_type" :value="__('I am a')" />
                        <x-select name="tutor_type" id="tutor_type" class="mt-1" required>
                            @foreach (\App\Models\TutorProfile::TYPES as $value => $label)
                                <option value="{{ $value }}" @selected(old('tutor_type', $profile?->tutor_type) === $value)>{{ __($label) }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('tutor_type')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="city_id" :value="__('City')" />
                        <x-select name="city_id" id="city_id" class="mt-1" required>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected(old('city_id', $profile->city_id ?? auth()->user()->city_id) == $city->id)>{{ $city->label }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('city_id')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="university" :value="__('University')" />
                        <x-text-input id="university" name="university" maxlength="150" class="mt-1" :value="old('university', $profile?->university)" />
                        <x-input-error :messages="$errors->get('university')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="department" :value="__('Department')" />
                        <x-text-input id="department" name="department" maxlength="150" class="mt-1" :value="old('department', $profile?->department)" />
                        <x-input-error :messages="$errors->get('department')" class="mt-1" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="phone" :value="__('Phone')" />
                        <x-text-input type="tel" id="phone" name="phone" class="mt-1" :value="old('phone', \App\Support\PhoneNumber::format(auth()->user()->phone))" required autocomplete="tel" placeholder="0533 123 45 67" />
                        <p class="hint">{{ __('Students see your phone and email only after you accept their request.') }}</p>
                        <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="bio" :value="__('About your lessons')" />
                        <textarea name="bio" id="bio" rows="5" maxlength="2000" class="field mt-1" required>{{ old('bio', $profile?->bio) }}</textarea>
                        <p class="hint">{{ __('Your experience, and how a lesson with you works.') }}</p>
                        <x-input-error :messages="$errors->get('bio')" class="mt-1" />
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">{{ __('Lessons') }}</h2>
                <div class="card-body space-y-5">
                    <div class="max-w-xs">
                        <x-input-label for="hourly_price" :value="__('Price per hour (TL)')" />
                        <x-text-input type="number" min="1" max="99999" step="0.01" id="hourly_price" name="hourly_price" class="mt-1" :value="old('hourly_price', $profile ? (float) $profile->hourly_price : '')" required />
                        <x-input-error :messages="$errors->get('hourly_price')" class="mt-1" />
                    </div>

                    <fieldset>
                        <legend class="font-semibold text-sm text-gray-800">{{ __('Subjects and levels you teach') }}</legend>
                        <div class="mt-2 border border-gray-300 rounded-md divide-y divide-gray-200">
                            @foreach ($subjects as $subject)
                                @php
                                    $pivot = $profile?->subjects->firstWhere('id', $subject->id)?->pivot;
                                    $checked = session()->hasOldInput() ? in_array($subject->id, (array) old('subjects', [])) : $pivot !== null;
                                @endphp
                                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5">
                                    <label class="inline-flex items-center gap-2">
                                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" class="check" @checked($checked)>
                                        {{ $subject->label }}
                                    </label>
                                    <x-select name="levels[{{ $subject->id }}]" class="!w-48" aria-label="{{ $subject->label }}: {{ __('Level') }}">
                                        <x-level-options :selected="old('levels.'.$subject->id, $pivot->level ?? 'secondary')" />
                                    </x-select>
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('subjects')" class="mt-1" />
                    </fieldset>

                    <div class="flex flex-col gap-2">
                        @foreach (['home_lessons' => __('I can teach at the home of the student'), 'travels_other_cities' => __('I can travel to other cities')] as $name => $label)
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="{{ $name }}" value="1" class="check" @checked(session()->hasOldInput() ? old($name) : $profile?->$name)>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">{{ __('Documents') }}</h2>
                <div class="card-body space-y-5">
                    <div>
                        <x-input-label for="verification_document" :value="__('Student document (student ID or certificate)')" />
                        <x-file-input id="verification_document" name="verification_document" accept=".pdf,.jpg,.jpeg,.png" />
                        <p class="hint">{{ __('Required for university students. PDF, JPG or PNG, up to 5 MB.') }}</p>
                        <x-input-error :messages="$errors->get('verification_document')" class="mt-1" />
                        @if ($profile?->documents->isNotEmpty())
                            <ul class="mt-3 border border-gray-300 rounded-md divide-y divide-gray-200 text-sm">
                                @foreach ($profile->documents as $document)
                                    <li class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2">
                                        <span class="break-all">{{ $document->original_name }}</span>
                                        <x-status-badge :status="$document->status" />
                                        @if ($document->status === 'rejected' && $document->admin_note)
                                            <span class="w-full text-red-700">{{ __('Reason: :reason', ['reason' => $document->admin_note]) }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div>
                        <x-input-label for="cv" :value="__('CV (optional)')" />
                        <x-file-input id="cv" name="cv" accept=".pdf" />
                        <p class="hint">{{ $profile?->cv_path ? __('A CV is already uploaded. A new file replaces it.') : __('PDF, up to 5 MB.') }}</p>
                        <x-input-error :messages="$errors->get('cv')" class="mt-1" />
                    </div>
                </div>
            </section>

            <div class="card card-body flex flex-wrap items-center justify-between gap-4">
                @if ($profile)
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" class="check" @checked(session()->hasOldInput() ? old('is_active') : $profile->is_active)>
                        {{ __('Show my profile in the search results') }}
                    </label>
                @endif
                <x-primary-button class="ml-auto">{{ __('Save profile') }}</x-primary-button>
                <p class="w-full text-sm text-gray-600">{{ __('After every change an administrator checks the profile again.') }}</p>
            </div>
        </form>
    </div>
</x-app-layout>
