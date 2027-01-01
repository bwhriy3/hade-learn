<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __('Cities') }}</h1>
    </x-slot>

    @include('admin.names', ['type' => 'cities', 'items' => $cities, 'addLabel' => __('New city')])
</x-app-layout>
