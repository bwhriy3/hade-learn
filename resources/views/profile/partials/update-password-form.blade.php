<section class="card">
    <h2 class="card-title">{{ __('Change password') }}</h2>

    <form method="post" action="{{ route('password.update') }}" class="card-body space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="current_password" :value="__('Current password')" />
            <x-password-input id="current_password" name="current_password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="new_password" :value="__('New password')" />
            <x-password-input id="new_password" name="password" rules required autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="new_password_confirmation" :value="__('Password again')" />
            <x-password-input id="new_password_confirmation" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            @if (session('status') === 'password-updated')
                <p role="status" class="text-sm font-medium text-green-700">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
