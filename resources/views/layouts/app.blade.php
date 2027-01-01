<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        @include('layouts.head')
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white border-b border-gray-300">
                    <div class="max-w-6xl mx-auto py-5 px-4 sm:px-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <x-flash />

            <main class="flex-1">
                {{ $slot }}
            </main>

            @include('layouts.footer')
        </div>

        <dialog id="confirm-dialog" class="w-full max-w-sm p-0 rounded-lg border border-gray-400 backdrop:bg-gray-900/40">
            <form method="dialog" class="p-5">
                <p data-text class="text-gray-900"></p>
                <div class="mt-5 flex justify-end gap-2">
                    <button class="btn btn-secondary">{{ __('Cancel') }}</button>
                    <button type="button" data-yes class="btn btn-danger">{{ __('Yes, delete') }}</button>
                </div>
            </form>
        </dialog>
    </body>
</html>
