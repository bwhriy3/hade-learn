@props(['active' => false])

<a @if ($active) aria-current="page" @endif {{ $attributes->class([
    'block px-3 py-2.5 rounded-md font-medium border',
    'bg-indigo-50 text-indigo-800 border-indigo-300' => $active,
    'text-gray-800 border-gray-200 hover:bg-gray-100' => ! $active,
]) }}>{{ $slot }}</a>
