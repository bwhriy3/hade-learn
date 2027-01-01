<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        @include('layouts.head')
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            <main class="flex-1 w-full max-w-lg mx-auto px-4 py-8">
                <div class="card">
                    @isset($title)
                        <h1 class="card-title text-lg">{{ $title }}</h1>
                    @endisset
                    <div class="card-body">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            @include('layouts.footer')
        </div>
    </body>
</html>
