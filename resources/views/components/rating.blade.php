@props(['tutor'])

@if ($tutor->review_count)
    <span {{ $attributes->merge(['class' => 'whitespace-nowrap']) }}><span class="text-amber-500" aria-hidden="true">★</span> <span class="font-semibold">{{ number_format($tutor->avg_rating, 1) }}</span> ({{ trans_choice(':count review|:count reviews', $tutor->review_count) }})</span>
@else
    <span {{ $attributes }}>{{ __('No reviews yet') }}</span>
@endif
