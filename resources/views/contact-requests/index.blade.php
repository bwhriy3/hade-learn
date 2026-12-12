<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Contact requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-md p-4">{{ session('status') }}</div>
            @endif

            @if (auth()->user()->hasRole('student'))
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Requests I sent</h3>
                    @forelse ($sent as $request)
                        <div class="border-t py-3">
                            <p class="font-medium">{{ $request->tutorProfile->user->name }}
                                <span @class(['ml-2 text-sm', 'text-yellow-600' => $request->status === 'pending', 'text-green-600' => $request->status === 'accepted', 'text-red-600' => $request->status === 'rejected'])>{{ ucfirst($request->status) }}</span>
                            </p>
                            @if ($request->isAccepted())
                                <p class="text-sm text-gray-600 mt-1">Contact: {{ $request->tutorProfile->user->email }} {{ $request->tutorProfile->user->phone }}</p>

                                @if (! $request->review)
                                    <form method="POST" action="{{ route('reviews.store', $request) }}" class="mt-2 flex items-center gap-2">
                                        @csrf
                                        <select name="rating" class="border-gray-300 rounded-md text-sm">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <option value="{{ $i }}">{{ $i }} ⭐</option>
                                            @endfor
                                        </select>
                                        <input type="text" name="comment" placeholder="Comment (optional)" class="border-gray-300 rounded-md text-sm flex-1">
                                        <x-secondary-button>Leave review</x-secondary-button>
                                    </form>
                                @else
                                    <p class="text-sm text-gray-500 mt-1">You rated this tutor {{ $request->review->rating }}/5.</p>
                                @endif
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500">No requests sent yet.</p>
                    @endforelse
                </div>
            @endif

            @if (auth()->user()->tutorProfile)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Requests I received</h3>
                    @forelse ($received as $request)
                        <div class="border-t py-3 flex justify-between items-center">
                            <div>
                                <p class="font-medium">{{ $request->student->name }}</p>
                                <p class="text-sm text-gray-500">{{ $request->subject->name ?? 'General' }} — {{ $request->message }}</p>
                                @if ($request->isAccepted())
                                    <p class="text-sm text-gray-600 mt-1">Contact: {{ $request->student->email }} {{ $request->student->phone }}</p>
                                @endif
                            </div>
                            @if ($request->status === 'pending')
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('contact-requests.respond', $request) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="decision" value="accepted">
                                        <x-primary-button>Accept</x-primary-button>
                                    </form>
                                    <form method="POST" action="{{ route('contact-requests.respond', $request) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="decision" value="rejected">
                                        <x-secondary-button>Reject</x-secondary-button>
                                    </form>
                                </div>
                            @else
                                <span @class(['text-sm font-medium', 'text-green-600' => $request->status === 'accepted', 'text-red-600' => $request->status === 'rejected'])>{{ ucfirst($request->status) }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500">No requests received yet.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
