<section class="card">
    <h2 class="card-title">{{ __('Personal information') }}</h2>

    <form method="post" action="{{ route('profile.update') }}" class="card-body space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $user->name)" required autocomplete="name" />
            <x-input-error class="mt-1" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-1" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone')" />
            <x-text-input id="phone" name="phone" type="tel" class="mt-1" :value="old('phone', \App\Support\PhoneNumber::format($user->phone))" autocomplete="tel" placeholder="0533 123 45 67" :required="$user->hasRole('tutor')" />
            <p class="hint">{{ __('Shown to the other person only after a request is accepted.') }}</p>
            <x-input-error class="mt-1" :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p role="status" class="text-sm font-medium text-green-700">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
