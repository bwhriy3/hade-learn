<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tutor approvals</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-md p-4">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Pending profiles</h3>
                @forelse ($pendingProfiles as $profile)
                    <div class="border-t py-3 flex justify-between items-start">
                        <div>
                            <p class="font-medium">{{ $profile->user->name }} ({{ $profile->tutor_type }}) — {{ $profile->city->name }}</p>
                            <p class="text-sm text-gray-500">{{ Str::limit($profile->bio, 140) }}</p>
                            @if ($profile->cv_path)
                                <a href="{{ route('admin.tutor-profiles.cv', $profile) }}" target="_blank" class="text-indigo-600 underline text-sm">View CV</a>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-2 shrink-0">
                            <form method="POST" action="{{ route('admin.tutor-profiles.approve', $profile) }}">
                                @csrf
                                <x-primary-button>Approve</x-primary-button>
                            </form>
                            <form method="POST" action="{{ route('admin.tutor-profiles.reject', $profile) }}" class="flex gap-2 items-start">
                                @csrf
                                <textarea name="rejection_reason" rows="2" maxlength="500" required
                                    placeholder="Reason shown to the tutor"
                                    class="text-sm w-56 border-gray-300 rounded-md shadow-sm"></textarea>
                                <x-secondary-button type="submit">Reject</x-secondary-button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Nothing pending.</p>
                @endforelse
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Pending verification documents</h3>
                @forelse ($pendingDocuments as $document)
                    <div class="border-t py-3 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $document->tutorProfile->user->name }}</p>
                            <a href="{{ route('admin.documents.view', $document) }}" target="_blank" class="text-indigo-600 underline text-sm">{{ $document->original_name }}</a>
                        </div>
                        <div class="flex flex-col items-end gap-2 shrink-0">
                            <form method="POST" action="{{ route('admin.documents.approve', $document) }}">
                                @csrf
                                <x-primary-button>Approve</x-primary-button>
                            </form>
                            <form method="POST" action="{{ route('admin.documents.reject', $document) }}" class="flex gap-2 items-start">
                                @csrf
                                <textarea name="admin_note" rows="2" maxlength="500" required
                                    placeholder="Reason shown to the tutor"
                                    class="text-sm w-56 border-gray-300 rounded-md shadow-sm"></textarea>
                                <x-secondary-button type="submit">Reject</x-secondary-button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Nothing pending.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
