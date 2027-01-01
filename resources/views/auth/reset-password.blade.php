<x-guest-layout>
    <x-slot name="title">{{ __('Choose a new password') }}</x-slot>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="password" :value="__('New password')" />
            <x-password-input id="password" name="password" rules required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="password_confirmation" :value="__('Password again')" />
            <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password" />
        </div>
        <x-primary-button class="w-full">{{ __('Save') }}</x-primary-button>
    </form>
</x-guest-layout>
