<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Requests accepted</p>
                    <p class="text-2xl font-bold mt-1">{{ $acceptedCount }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5 flex items-center justify-between">
                    <p class="text-gray-600">Looking for a tutor?</p>
                    <a href="{{ route('search.index') }}" class="text-indigo-600 underline font-medium">Search now</a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Recent contact requests</h3>
                @forelse ($sentRequests as $request)
                    <div class="border-t py-3 flex justify-between items-center">
                        <span>{{ $request->tutorProfile->user->name }}</span>
                        <span @class(['text-sm font-medium', 'text-yellow-600' => $request->status === 'pending', 'text-green-600' => $request->status === 'accepted', 'text-red-600' => $request->status === 'rejected'])>{{ ucfirst($request->status) }}</span>
                    </div>
                @empty
                    <p class="text-gray-500">You haven't contacted any tutors yet.</p>
                @endforelse
                <a href="{{ route('contact-requests.index') }}" class="text-indigo-600 underline text-sm mt-4 inline-block">View all</a>
            </div>
        </div>
    </div>
</x-app-layout>
