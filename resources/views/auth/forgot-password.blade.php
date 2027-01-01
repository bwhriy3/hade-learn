<x-guest-layout>
    <x-slot name="title">{{ __('Forgot your password?') }}</x-slot>

    <p class="mb-4 text-sm text-gray-700">{{ __('Write your email address and we will send you a link to choose a new password.') }}</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <x-primary-button class="w-full">{{ __('Send the link') }}</x-primary-button>
    </form>
</x-guest-layout>
