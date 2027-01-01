{{-- Used by all of Laravel's error pages (403, 404, 419, 500 ...). --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>HADE LEARN</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <main class="max-w-lg mx-auto px-4 py-20">
            <div class="card card-body text-center">
                <p class="text-3xl font-bold">@yield('code')</p>
                <h1 class="mt-2 text-lg font-semibold">@yield('message')</h1>
                <a href="{{ url('/') }}" class="btn btn-primary mt-6">{{ __('Go to the home page') }}</a>
            </div>
        </main>
    </body>
</html>
