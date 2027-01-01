@props(['active' => false])

<a @if ($active) aria-current="page" @endif {{ $attributes->class([
    'px-3 py-2 rounded-md text-sm font-medium whitespace-nowrap',
    'bg-indigo-50 text-indigo-800 border border-indigo-300' => $active,
    'text-gray-700 border border-transparent hover:bg-gray-100' => ! $active,
]) }}>{{ $slot }}</a>
