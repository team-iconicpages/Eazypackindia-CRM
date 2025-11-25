@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-md shadow-sm focus:outline-none']) }} style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
