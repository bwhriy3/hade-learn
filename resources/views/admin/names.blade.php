{{-- Shared by the cities and subjects pages. --}}
<div class="page max-w-3xl">
    <form method="POST" action="{{ route("admin.$type.store") }}" class="card card-body">
        @csrf
        <x-input-label for="new-name" :value="$addLabel" />
        <div class="mt-1 flex gap-2">
            <x-text-input id="new-name" name="name" maxlength="60" required :value="old('_method') ? '' : old('name')" />
            <x-primary-button>{{ __('Add') }}</x-primary-button>
        </div>
        <p class="hint">{{ __('Write the name in English. Inactive names are hidden from the forms.') }}</p>
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </form>

    <div class="card">
        @foreach ($items as $item)
            <div class="row flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route("admin.$type.update", $item) }}" class="flex flex-wrap sm:flex-nowrap items-center gap-3 flex-1">
                    @csrf
                    @method('PATCH')
                    <x-text-input name="name" maxlength="60" :value="$item->name" required aria-label="{{ __('Name') }}" />
                    @if ($item->label !== $item->name)
                        <span class="text-sm text-gray-600 whitespace-nowrap sm:w-28">{{ $item->label }}</span>
                    @endif
                    <label class="inline-flex items-center gap-2 text-sm whitespace-nowrap">
                        <input type="checkbox" name="is_active" value="1" class="check" @checked($item->is_active)>
                        {{ __('Active') }}
                    </label>
                    <x-secondary-button>{{ __('Save') }}</x-secondary-button>
                </form>
                <form method="POST" action="{{ route("admin.$type.destroy", $item) }}" data-confirm="{{ __('Delete :name?', ['name' => $item->label]) }}">
                    @csrf
                    @method('DELETE')
                    <x-danger-button>{{ __('Delete') }}</x-danger-button>
                </form>
            </div>
        @endforeach
    </div>
</div>
