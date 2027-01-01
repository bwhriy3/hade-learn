<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Hello, :name', ['name' => auth()->user()->name]) }}</h1>
    </x-slot>

    <div class="page max-w-6xl">
        @if (! $profile)
            <div class="card card-body flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-semibold">{{ __('You do not have a tutor profile yet') }}</h2>
                    <p class="hint">{{ __('Students can find you after you create it and an administrator approves it.') }}</p>
                </div>
                <a href="{{ route('tutor.profile.edit') }}" class="btn btn-primary">{{ __('Create my profile') }}</a>
            </div>
        @else
            @if ($profile->status !== 'approved')
                <div @class(['rounded-md border px-4 py-3', 'border-amber-500 bg-amber-50 text-amber-900' => $profile->status === 'pending', 'border-red-500 bg-red-50 text-red-900' => $profile->status === 'rejected'])>
                    @if ($profile->status === 'pending')
                        {{ __('An administrator is checking your profile. Students cannot see it yet.') }}
                        @if ($profile->tutor_type === 'university_student' && ! $profile->documents->whereIn('status', ['pending', 'approved'])->count())
                            <strong>{{ __('Your student document is missing. Please upload it.') }}</strong>
                        @endif
                    @else
                        {{ __('Your profile was rejected.') }} {{ __('Reason: :reason', ['reason' => $profile->rejection_reason]) }}
                    @endif
                </div>
            @endif

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="card card-body flex flex-col items-start gap-2">
                    <h2 class="text-sm text-gray-600">{{ __('Profile status') }}</h2>
                    <x-status-badge :status="$profile->status" class="!text-sm" />
                    <a href="{{ route('tutor.profile.edit') }}" class="link text-sm mt-auto">{{ __('Edit profile') }}</a>
                </div>
                <div class="card card-body flex flex-col items-start gap-2">
                    <h2 class="text-sm text-gray-600">{{ __('Requests waiting for your answer') }}</h2>
                    <p class="text-2xl font-bold">{{ $pendingRequests }}</p>
                    <a href="{{ route('contact-requests.index') }}" class="link text-sm mt-auto">{{ __('See all requests') }}</a>
                </div>
                <div class="card card-body flex flex-col items-start gap-2">
                    <h2 class="text-sm text-gray-600">{{ __('Rating') }}</h2>
                    <x-rating :tutor="$profile" class="text-lg" />
                    @if ($profile->status === 'approved' && $profile->is_active)
                        <a href="{{ route('tutors.show', $profile) }}" class="link text-sm mt-auto">{{ __('See my public profile') }}</a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
