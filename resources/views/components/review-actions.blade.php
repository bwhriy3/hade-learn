@props(['approve', 'reject', 'field', 'id'])

{{-- Approve, or open the reason box and reject. --}}
<div x-data="{ rejecting: false }" class="sm:w-72 shrink-0">
    <div class="flex sm:justify-end gap-2">
        <form method="POST" action="{{ $approve }}">
            @csrf
            <x-primary-button>{{ __('Approve') }}</x-primary-button>
        </form>
        <button type="button" class="btn btn-danger" @click="rejecting = ! rejecting" :aria-expanded="rejecting">{{ __('Reject') }}</button>
    </div>
    <form x-show="rejecting" style="display: none" method="POST" action="{{ $reject }}" class="mt-3 border border-gray-300 rounded-md p-3">
        @csrf
        <x-input-label for="{{ $id }}" :value="__('Reason (the tutor will see it)')" />
        <textarea id="{{ $id }}" name="{{ $field }}" rows="3" maxlength="500" required class="field mt-1"></textarea>
        <x-danger-button class="mt-2 w-full">{{ __('Send the rejection') }}</x-danger-button>
    </form>
</div>
