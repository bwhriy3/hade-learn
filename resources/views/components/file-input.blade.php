@props(['id', 'name', 'accept'])

{{-- The browser writes "Choose file" in its own language, so the real input is hidden behind our own button. --}}
<div x-data="{ file: '' }" class="mt-1 flex items-center border border-gray-400 rounded-md bg-white overflow-hidden focus-within:ring-2 focus-within:ring-indigo-600">
    <input type="file" id="{{ $id }}" name="{{ $name }}" accept="{{ $accept }}" class="sr-only"
        @change="file = $event.target.files[0]?.name ?? ''">
    <label for="{{ $id }}" class="shrink-0 px-4 py-2 text-sm font-semibold bg-gray-100 border-r border-gray-400 cursor-pointer hover:bg-gray-200">{{ __('Choose file') }}</label>
    <span class="px-3 text-sm text-gray-700 truncate" x-text="file || @js(__('No file chosen'))">{{ __('No file chosen') }}</span>
</div>
