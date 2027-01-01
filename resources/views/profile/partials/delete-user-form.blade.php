<section class="card">
    <h2 class="card-title">{{ __('Delete account') }}</h2>

    <div class="card-body">
        <p class="text-sm text-gray-700 mb-4">{{ __('Your account and all of its data are deleted permanently.') }}</p>

        <x-danger-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'confirm-user-deletion')">{{ __('Delete account') }}</x-danger-button>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" max-width="md" focusable>
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-5">
                @csrf
                @method('delete')

                <p class="font-semibold">{{ __('Write your password to delete the account.') }}</p>

                <div>
                    <x-input-label for="delete_password" :value="__('Password')" />
                    <x-password-input id="delete_password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
                </div>

                <div class="flex justify-end gap-2">
                    <x-secondary-button type="button" x-on:click="$dispatch('close')">{{ __('Cancel') }}</x-secondary-button>
                    <x-danger-button>{{ __('Delete account') }}</x-danger-button>
                </div>
            </form>
        </x-modal>
    </div>
</section>
