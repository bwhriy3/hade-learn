{{-- Result of the last action. The account page shows its own short codes (e.g. "profile-updated"). --}}
@php
    $status = session('status');
    $status = in_array($status, ['profile-updated', 'password-updated', 'verification-link-sent'], true) ? null : $status;
@endphp

@if ($status || $errors->has('form'))
    <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 pt-6 space-y-3">
        @if ($status)
            <p role="status" class="rounded-md border border-green-600 bg-green-50 text-green-900 px-4 py-3">{{ $status }}</p>
        @endif
        @error('form')
            <p role="alert" class="rounded-md border border-red-500 bg-red-50 text-red-900 px-4 py-3">{{ $message }}</p>
        @enderror
    </div>
@endif
