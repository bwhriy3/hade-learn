@php
    $user = auth()->user();
    $links = [];

    if ($user?->hasRole('admin')) {
        $links = [
            [__('Overview'), 'admin.index'],
            [__('Tutor approvals'), 'admin.tutor-approvals.index'],
            [__('Cities'), 'admin.cities.index'],
            [__('Subjects'), 'admin.subjects.index'],
        ];
    } elseif ($user) {
        $links[] = [__('Dashboard'), 'dashboard'];
        if ($user->hasRole('tutor')) {
            $links[] = [__('My tutor profile'), 'tutor.profile.edit'];
        }
        $links[] = [__('Contact requests'), 'contact-requests.index'];
    }

    if (! $user?->hasRole('admin')) {
        $links[] = [__('Find a tutor'), 'search.index'];
    }
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-300">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between gap-4 h-16">
            <a href="{{ $user ? route('dashboard') : url('/') }}" class="flex items-center gap-2 shrink-0">
                <x-application-logo class="h-9 w-9" />
                <span class="text-lg font-bold tracking-tight text-indigo-900 whitespace-nowrap">HADE LEARN</span>
            </a>

            <div class="hidden lg:flex items-center gap-1 flex-1">
                @foreach ($links as [$label, $name])
                    <x-nav-link :href="route($name)" :active="request()->routeIs($name)">{{ $label }}</x-nav-link>
                @endforeach
            </div>

            <div class="hidden lg:flex items-center gap-3">
                <x-language-switcher />

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="btn btn-secondary max-w-[12rem]">
                                <span class="truncate">{{ $user->name }}</span>
                                <svg class="fill-current h-4 w-4 shrink-0" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Account settings') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="block w-full px-4 py-2 text-start text-sm text-gray-800 hover:bg-gray-100">{{ __('Log out') }}</button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Register') }}</a>
                @endauth
            </div>

            <button @click="open = ! open" class="lg:hidden btn btn-secondary" :aria-expanded="open">{{ __('Menu') }}</button>
        </div>
    </div>

    <div x-show="open" style="display: none" class="lg:hidden border-t border-gray-300 px-4 py-4 space-y-4">
        <div class="space-y-1">
            @foreach ($links as [$label, $name])
                <x-responsive-nav-link :href="route($name)" :active="request()->routeIs($name)">{{ $label }}</x-responsive-nav-link>
            @endforeach
            @auth
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">{{ __('Account settings') }}</x-responsive-nav-link>
            @endauth
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-language-switcher />
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-secondary">{{ __('Log out') }}</button>
                </form>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-secondary">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Register') }}</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
