<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administrator Panel</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="font-semibold mb-4">Registered users by role</p>
                <div class="grid grid-cols-3 gap-4">
                    @foreach (['student' => 'Students / Parents', 'tutor' => 'Tutors', 'admin' => 'Administrators'] as $key => $label)
                        <div class="border rounded-lg p-4 text-center">
                            <div class="text-3xl font-bold text-indigo-700">{{ $counts[$key] ?? 0 }}</div>
                            <div class="text-gray-600 mt-1">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-6 space-x-4">
                    <a href="{{ route('admin.tutor-approvals.index') }}" class="text-indigo-600 underline">Go to tutor approvals &rarr;</a>
                    <a href="{{ route('admin.cities.index') }}" class="text-indigo-600 underline">Manage cities &rarr;</a>
                    <a href="{{ route('admin.subjects.index') }}" class="text-indigo-600 underline">Manage subjects &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
