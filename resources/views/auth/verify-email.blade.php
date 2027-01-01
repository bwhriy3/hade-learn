<x-guest-layout>
    <x-slot name="title">{{ __('Confirm your email address') }}</x-slot>

    <p class="mb-4 text-sm text-gray-700">{{ __('Please open the link we sent to your email address. If you did not get it, we can send it again.') }}</p>

    @if (session('status') == 'verification-link-sent')
        <p class="mb-4 font-medium text-sm text-green-700">{{ __('A new link was sent.') }}</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-primary-button class="w-full">{{ __('Send the link again') }}</x-primary-button>
    </form>
</x-guest-layout>
