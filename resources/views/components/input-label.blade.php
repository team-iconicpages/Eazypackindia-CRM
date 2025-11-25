@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm']) }} style="color: #000000;">
    {{ $value ?? $slot }}
</label>
