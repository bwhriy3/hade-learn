@props(['selected' => null])

@foreach (\App\Models\TutorProfile::LEVELS as $value => $label)
    <option value="{{ $value }}" @selected($selected === $value)>{{ __($label) }}</option>
@endforeach
