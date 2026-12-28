<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Tutor Profile</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-md p-4">{{ session('status') }}</div>
            @endif

            @if ($profile)
                <div class="bg-white shadow-sm sm:rounded-lg p-4 flex items-center justify-between">
                    <span>Status:
                        <span @class([
                            'font-semibold',
                            'text-green-600' => $profile->status === 'approved',
                            'text-yellow-600' => $profile->status === 'pending',
                            'text-red-600' => $profile->status === 'rejected',
                        ])>{{ ucfirst($profile->status) }}</span>
                        @if ($profile->isVerified())
                            <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                        @endif
                    </span>
                    @if ($profile->status === 'rejected' && $profile->rejection_reason)
                        <span class="text-sm text-red-600">Reason: {{ $profile->rejection_reason }}</span>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.profile.update') }}" enctype="multipart/form-data" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="city_id" value="City" />
                    <select name="city_id" id="city_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('city_id', $profile->city_id ?? null) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('city_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="Phone" />
                    <x-text-input type="tel" id="phone" name="phone" class="block mt-1 w-full" :value="old('phone', auth()->user()->phone)" required placeholder="0533 123 4567" />
                    <p class="text-sm text-gray-500 mt-1">Students see your phone and email only after you accept their request.</p>
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="tutor_type" value="I am a" />
                    <select name="tutor_type" id="tutor_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                        <option value="graduate" @selected(old('tutor_type', $profile->tutor_type ?? null) === 'graduate')>University graduate</option>
                        <option value="university_student" @selected(old('tutor_type', $profile->tutor_type ?? null) === 'university_student')>University student</option>
                    </select>
                    <p class="text-sm text-gray-500 mt-1">University students must upload a verification document below.</p>
                </div>

                <div>
                    <x-input-label for="bio" value="Biography" />
                    <textarea name="bio" id="bio" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ old('bio', $profile->bio ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="university" value="University" />
                        <x-text-input id="university" name="university" class="block mt-1 w-full" :value="old('university', $profile->university ?? '')" />
                    </div>
                    <div>
                        <x-input-label for="department" value="Department" />
                        <x-text-input id="department" name="department" class="block mt-1 w-full" :value="old('department', $profile->department ?? '')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="hourly_price" value="Hourly price (TL)" />
                    <x-text-input type="number" step="0.01" id="hourly_price" name="hourly_price" class="block mt-1 w-full" :value="old('hourly_price', $profile->hourly_price ?? '')" required />
                    <x-input-error :messages="$errors->get('hourly_price')" class="mt-2" />
                </div>

                <div>
                    <x-input-label value="Subjects and level taught" />
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-1">
                        @foreach ($subjects as $subject)
                            @php $pivot = $profile?->subjects->firstWhere('id', $subject->id)?->pivot; @endphp
                            <div class="flex items-center gap-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                        @checked($pivot !== null)>
                                    <span class="ml-2">{{ $subject->name }}</span>
                                </label>
                                <select name="levels[{{ $subject->id }}]" class="text-sm border-gray-300 rounded-md shadow-sm">
                                    <option value="primary" @selected(($pivot->level ?? 'secondary') === 'primary')>Primary</option>
                                    <option value="secondary" @selected(($pivot->level ?? 'secondary') === 'secondary')>Secondary</option>
                                    <option value="high_school" @selected(($pivot->level ?? 'secondary') === 'high_school')>High school</option>
                                    <option value="university" @selected(($pivot->level ?? 'secondary') === 'university')>University</option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('subjects')" class="mt-2" />
                </div>

                <div class="flex gap-6">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="travels_other_cities" value="1" @checked($profile->travels_other_cities ?? false)>
                        <span class="ml-2">I can travel to other cities</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="home_lessons" value="1" @checked($profile->home_lessons ?? false)>
                        <span class="ml-2">I offer home lessons</span>
                    </label>
                </div>

                <div>
                    <x-input-label for="cv" value="CV / Portfolio (PDF)" />
                    <input type="file" id="cv" name="cv" class="block mt-1 w-full">
                    @if ($profile?->cv_path)
                        <p class="text-sm text-gray-500 mt-1">A file is already uploaded.</p>
                    @endif
                    <x-input-error :messages="$errors->get('cv')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="verification_document" value="Verification document (student ID / certificate)" />
                    <input type="file" id="verification_document" name="verification_document" class="block mt-1 w-full">
                    @if ($profile?->documents->isNotEmpty())
                        <ul class="text-sm text-gray-600 mt-2 space-y-1">
                            @foreach ($profile->documents as $document)
                                <li>{{ $document->original_name }} — <span class="font-medium">{{ ucfirst($document->status) }}</span>
                                    @if ($document->status === 'rejected' && $document->admin_note)
                                        <span class="text-red-600">(Reason: {{ $document->admin_note }})</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <x-input-error :messages="$errors->get('verification_document')" class="mt-2" />
                </div>

                @if ($profile)
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" @checked($profile->is_active)>
                            <span class="ml-2">Profile is active (visible in search results)</span>
                        </label>
                        <p class="text-sm text-gray-500 mt-1">Uncheck this to temporarily hide your profile without deleting it.</p>
                    </div>
                @endif

                <x-primary-button>Save profile</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
