<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Hello, :name', ['name' => auth()->user()->name]) }}</h1>
    </x-slot>

    <div class="page max-w-6xl">
        <div class="card card-body flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold">{{ __('Are you looking for a tutor?') }}</h2>
                <p class="hint">{{ __('Search by city, subject, level and budget.') }}</p>
            </div>
            <a href="{{ route('search.index') }}" class="btn btn-primary">{{ __('Find a tutor') }}</a>
        </div>

        <section class="card">
            <div class="card-title flex flex-wrap items-center justify-between gap-2">
                <h2>{{ __('Latest requests') }}</h2>
                <span class="text-sm font-normal text-gray-600">{{ __('Accepted') }}: {{ $acceptedCount }}</span>
            </div>
            @forelse ($sentRequests as $request)
                <div class="row flex flex-wrap items-center justify-between gap-2">
                    <span class="font-medium">{{ $request->tutorProfile->user->name }}</span>
                    <x-status-badge :status="$request->status" />
                </div>
            @empty
                <p class="card-body text-gray-600">{{ __('You have not sent any requests yet.') }}</p>
            @endforelse
            @if ($sentRequests->isNotEmpty())
                <div class="border-t border-gray-300 px-5 py-3"><a href="{{ route('contact-requests.index') }}" class="link text-sm">{{ __('See all requests') }}</a></div>
            @endif
        </section>
    </div>
</x-app-layout>
