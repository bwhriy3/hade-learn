<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Subjects') }}</h1>
    </x-slot>

    @include('admin.names', ['type' => 'subjects', 'items' => $subjects, 'addLabel' => __('New subject')])
</x-app-layout>
