@props(['light' => false])
<svg {{ $attributes }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="20" cy="24" r="15" fill="{{ $light ? '#FFFFFF' : '#4338CA' }}" fill-opacity="{{ $light ? '0.95' : '1' }}" />
    <circle cx="30" cy="24" r="15" fill="#F59E0B" fill-opacity="0.92" />
</svg>
