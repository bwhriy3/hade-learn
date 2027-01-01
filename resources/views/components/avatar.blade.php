@props(['name'])

<span aria-hidden="true" {{ $attributes->class(['avatar']) }}>{{ collect(explode(' ', $name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span>
