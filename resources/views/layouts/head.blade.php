<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name', 'HADE LEARN') }}</title>
<script>
    window.formMessages = @js([
        'required' => __('Please fill in this field.'),
        'select' => __('Please choose an option.'),
        'file' => __('Please choose a file.'),
        'email' => __('Please enter a valid email address.'),
        'number' => __('Please enter a valid number.'),
        'invalid' => __('Please check this field.'),
    ]);
</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
