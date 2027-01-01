<x-guest-layout>
    <x-slot name="title">{{ __('Create an account') }}</x-slot>

    @php $role = old('role', request('role') === 'tutor' ? 'tutor' : 'student'); @endphp

    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ role: @js($role) }">
        @csrf

        <!-- Role (FR-01, FR-05) -->
        <fieldset>
            <legend class="font-semibold text-sm text-gray-800">{{ __('I am registering as') }}</legend>
            <div class="mt-1 grid grid-cols-2 gap-3">
                @foreach (['student' => __('Student / Parent'), 'tutor' => __('Tutor')] as $value => $label)
                    <label class="flex items-center gap-2 px-3 py-2.5 rounded-md border cursor-pointer text-sm font-medium" :class="role === '{{ $value }}' ? 'border-indigo-700 bg-indigo-50 text-indigo-900' : 'border-gray-400 bg-white'">
                        <input type="radio" name="role" value="{{ $value }}" x-model="role" class="border-gray-400 text-indigo-700 focus:ring-indigo-600" @checked($role === $value) required>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </fieldset>

        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input id="name" class="mt-1" type="text" name="name" :value="old('name')" maxlength="255" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Phone: shown only after a contact request is accepted -->
        <div>
            <x-input-label for="phone">{{ __('Phone') }} <span x-show="role === 'student'" class="font-normal text-gray-600">{{ __('(optional)') }}</span></x-input-label>
            <x-text-input id="phone" class="mt-1" type="tel" name="phone" :value="old('phone')" autocomplete="tel" placeholder="0533 123 45 67" x-bind:required="role === 'tutor'" />
            <p class="hint">{{ __('Shown to the other person only after a request is accepted.') }}</p>
            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
        </div>

        <!-- City (FR-01) -->
        <div>
            <x-input-label for="city_id" :value="__('City')" />
            <x-select id="city_id" name="city_id" required class="mt-1">
                <option value="">{{ __('Choose your city') }}</option>
                @foreach ($cities as $city)
                    <option value="{{ $city->id }}" @selected((int) old('city_id') === $city->id)>{{ $city->label }}</option>
                @endforeach
            </x-select>
            <x-input-error :messages="$errors->get('city_id')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-password-input id="password" name="password" rules required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Password again')" />
            <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <p class="text-sm text-gray-700">
            {{ __('By registering you accept these documents:') }}
            <a href="{{ route('terms') }}" target="_blank" class="link">{{ __('Terms of Use') }}</a>,
            <a href="{{ route('privacy') }}" target="_blank" class="link">{{ __('Privacy Policy') }}</a>
        </p>

        <x-primary-button class="w-full">{{ __('Register') }}</x-primary-button>

        <p class="pt-4 border-t border-gray-300 text-center text-sm text-gray-700">
            {{ __('Already registered?') }} <a class="link" href="{{ route('login') }}">{{ __('Log in') }}</a>
        </p>
    </form>
</x-guest-layout>
