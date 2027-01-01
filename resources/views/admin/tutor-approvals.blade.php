<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Tutor approvals') }}</h1>
    </x-slot>

    <div class="page max-w-5xl">
        <section class="card">
            <h2 class="card-title">{{ __('Profiles waiting for approval') }} ({{ $pendingProfiles->count() }})</h2>
            @forelse ($pendingProfiles as $profile)
                <div class="row flex flex-col sm:flex-row justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $profile->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ __(\App\Models\TutorProfile::TYPES[$profile->tutor_type]) }} · {{ $profile->city->label }}</p>
                        <p class="mt-2 text-gray-800 break-words">{{ $profile->bio }}</p>
                        @if ($profile->tutor_type === 'university_student' && $profile->documents->whereIn('status', ['pending', 'approved'])->isEmpty())
                            <p class="mt-2 text-sm font-medium text-red-700">{{ __('No student document uploaded') }}</p>
                        @endif
                        @if ($profile->cv_path)
                            <a href="{{ route('admin.tutor-profiles.cv', $profile) }}" target="_blank" class="link text-sm mt-2 inline-block">{{ __('Open the CV') }}</a>
                        @endif
                    </div>
                    <x-review-actions id="profile-{{ $profile->id }}" field="rejection_reason"
                        :approve="route('admin.tutor-profiles.approve', $profile)" :reject="route('admin.tutor-profiles.reject', $profile)" />
                </div>
            @empty
                <p class="card-body text-gray-600">{{ __('Nothing is waiting.') }}</p>
            @endforelse
        </section>

        <section class="card">
            <h2 class="card-title">{{ __('Student documents waiting for approval') }} ({{ $pendingDocuments->count() }})</h2>
            @forelse ($pendingDocuments as $document)
                <div class="row flex flex-col sm:flex-row justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $document->tutorProfile->user->name }}</p>
                        <a href="{{ route('admin.documents.view', $document) }}" target="_blank" class="link text-sm break-all">{{ $document->original_name }}</a>
                    </div>
                    <x-review-actions id="document-{{ $document->id }}" field="admin_note"
                        :approve="route('admin.documents.approve', $document)" :reject="route('admin.documents.reject', $document)" />
                </div>
            @empty
                <p class="card-body text-gray-600">{{ __('Nothing is waiting.') }}</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
