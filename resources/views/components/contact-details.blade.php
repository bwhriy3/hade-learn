@props(['user'])

{{-- Only used for accepted requests. --}}
<dl class="rounded-md border border-green-600 bg-green-50 px-4 py-3 flex flex-wrap gap-x-8 gap-y-2 text-sm">
    <div><dt class="text-gray-700">{{ __('Phone') }}</dt><dd class="font-semibold">
        @if ($user->phone)
            <a href="tel:{{ $user->phone }}" class="hover:underline">{{ \App\Support\PhoneNumber::format($user->phone) }}</a>
        @else
            {{ __('Not given') }}
        @endif
    </dd></div>
    <div><dt class="text-gray-700">{{ __('Email') }}</dt><dd class="font-semibold break-all"><a href="mailto:{{ $user->email }}" class="hover:underline">{{ $user->email }}</a></dd></div>
</dl>
