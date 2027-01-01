<x-guest-layout>
    <x-slot name="title">{{ __('Log in') }}</x-slot>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-password-input id="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" class="check" name="remember">
                {{ __('Remember me') }}
            </label>
            <a class="link" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
        </div>

        <x-primary-button class="w-full">{{ __('Log in') }}</x-primary-button>

        <p class="pt-4 border-t border-gray-300 text-center text-sm text-gray-700">
            {{ __('No account yet?') }} <a class="link" href="{{ route('register') }}">{{ __('Register') }}</a>
        </p>
    </form>
</x-guest-layout>
