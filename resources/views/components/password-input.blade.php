@props(['id', 'name', 'rules' => false])

{{-- rules: also list what a new password needs, ticked while typing (same rules as AppServiceProvider). --}}
<div x-data="{ value: '', visible: false }">
    <div class="relative mt-1">
        <input id="{{ $id }}" name="{{ $name }}" :type="visible ? 'text' : 'password'" type="password" x-model="value"
            {{ $attributes->merge(['class' => 'field pr-20']) }}>
        <button type="button" @click="visible = ! visible" class="absolute inset-y-0 right-0 px-3 text-sm font-medium text-indigo-700 hover:underline"
            x-text="visible ? @js(__('Hide')) : @js(__('Show'))">{{ __('Show') }}</button>
    </div>

    @if ($rules)
        <ul class="mt-2 grid sm:grid-cols-2 gap-x-4 gap-y-1 text-sm text-gray-600">
            @foreach ([
                'value.length >= 8' => __('At least 8 characters'),
                '/\p{Lu}/u.test(value)' => __('One uppercase letter'),
                '/\p{Ll}/u.test(value)' => __('One lowercase letter'),
                '/\p{N}/u.test(value)' => __('One number'),
            ] as $test => $text)
                <li :class="{{ $test }} && 'text-green-700 font-medium'"><span class="inline-block w-4" x-text="{{ $test }} ? '✓' : '•'">•</span>{{ $text }}</li>
            @endforeach
        </ul>
    @endif
</div>
