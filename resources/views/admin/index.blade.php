<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Overview') }}</h1>
    </x-slot>

    <div class="page max-w-6xl">
        <section>
            <h2 class="font-semibold mb-3">{{ __('Registered users') }}</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach (['student' => __('Students and parents'), 'tutor' => __('Tutors'), 'admin' => __('Administrators')] as $key => $label)
                    <div class="card card-body">
                        <p class="text-sm text-gray-600">{{ $label }}</p>
                        <p class="text-3xl font-bold mt-1">{{ $counts[$key] ?? 0 }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card">
            <h2 class="card-title">{{ __('Management') }}</h2>
            @foreach ([
                ['admin.tutor-approvals.index', __('Tutor approvals'), __('Check new profiles and student documents.')],
                ['admin.cities.index', __('Cities'), __('Add, rename or hide cities.')],
                ['admin.subjects.index', __('Subjects'), __('Add, rename or hide subjects.')],
            ] as [$name, $title, $text])
                <div class="row flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold">{{ $title }}</p>
                        <p class="text-sm text-gray-600">{{ $text }}</p>
                    </div>
                    <a href="{{ route($name) }}" class="btn btn-secondary">{{ __('Open') }}</a>
                </div>
            @endforeach
        </section>
    </div>
</x-app-layout>
