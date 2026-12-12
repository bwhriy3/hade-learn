<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage subjects</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-md p-4">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.subjects.store') }}" class="bg-white shadow-sm sm:rounded-lg p-4 flex gap-3">
                @csrf
                <x-text-input name="name" class="block w-full" placeholder="New subject name" required :value="old('name')" />
                <x-primary-button>Add</x-primary-button>
            </form>
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

            <div class="bg-white shadow-sm sm:rounded-lg divide-y">
                @foreach ($subjects as $subject)
                    <div class="p-4 flex items-center gap-3">
                        <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="flex items-center gap-3 flex-1">
                            @csrf
                            @method('PATCH')
                            <x-text-input name="name" class="flex-1" :value="$subject->name" required />
                            <label class="inline-flex items-center text-sm whitespace-nowrap">
                                <input type="checkbox" name="is_active" value="1" @checked($subject->is_active)>
                                <span class="ml-2">Active</span>
                            </label>
                            <x-secondary-button>Save</x-secondary-button>
                        </form>
                        <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}"
                            onsubmit="return confirm('Remove {{ $subject->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm hover:underline">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
