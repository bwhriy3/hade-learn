<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tutor Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (! $profile)
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-md p-4">
                    You haven't created your tutor profile yet.
                    <a href="{{ route('tutor.profile.edit') }}" class="underline font-medium">Create it now</a> so students can find you.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <p class="text-sm text-gray-500">Profile status</p>
                        <p @class([
                            'text-2xl font-bold mt-1',
                            'text-green-600' => $profile->status === 'approved',
                            'text-yellow-600' => $profile->status === 'pending',
                            'text-red-600' => $profile->status === 'rejected',
                        ])>{{ ucfirst($profile->status) }}</p>
                        @if ($profile->isVerified())
                            <span class="inline-block mt-1 bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Verified</span>
                        @endif
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <p class="text-sm text-gray-500">Pending contact requests</p>
                        <p class="text-2xl font-bold mt-1">{{ $pendingRequests }}</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <p class="text-sm text-gray-500">Rating</p>
                        <p class="text-2xl font-bold mt-1">⭐ {{ number_format($profile->avg_rating, 1) }} <span class="text-sm font-normal text-gray-500">({{ $profile->review_count }})</span></p>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6 flex justify-between items-center">
                    <p class="text-gray-600">Keep your profile up to date and respond to requests quickly.</p>
                    <div class="flex gap-3">
                        <a href="{{ route('tutor.profile.edit') }}" class="text-indigo-600 underline">Edit profile</a>
                        <a href="{{ route('contact-requests.index') }}" class="text-indigo-600 underline">View requests</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
