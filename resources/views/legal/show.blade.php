{{-- Terms of use and privacy policy. The texts are in lang/{en,tr,ru}/legal.php. --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">{{ __("legal.$page.title") }}</h1>
    </x-slot>

    <div class="page max-w-3xl">
        <div class="card">
            @foreach (__("legal.$page.sections") as $heading => $text)
                <section class="row">
                    <h2 class="font-semibold">{{ $loop->iteration }}. {{ $heading }}</h2>
                    <p class="mt-1 text-gray-800 leading-relaxed">{{ $text }}</p>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
