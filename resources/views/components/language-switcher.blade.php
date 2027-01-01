<div class="inline-flex border border-gray-400 rounded-md overflow-hidden text-sm" role="group" aria-label="{{ __('Language') }}">
    @foreach (config('app.locales') as $code => $name)
        <a href="{{ route('locale', $code) }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $name }}" aria-label="{{ $name }}"
            @if (app()->getLocale() === $code) aria-current="true" @endif
            @class([
                'px-2.5 py-2 font-semibold border-gray-400',
                'border-l' => ! $loop->first,
                'bg-indigo-700 text-white' => app()->getLocale() === $code,
                'bg-white text-gray-700 hover:bg-gray-100' => app()->getLocale() !== $code,
            ])>{{ strtoupper($code) }}</a>
    @endforeach
</div>
