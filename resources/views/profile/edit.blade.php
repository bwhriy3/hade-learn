<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Account settings') }}</h1>
    </x-slot>

    <div class="page max-w-3xl">
        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
        @include('profile.partials.delete-user-form')
    </div>
</x-app-layout>
