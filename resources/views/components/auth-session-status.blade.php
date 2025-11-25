@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm']) }} style="color: #6bc94f;">
        {{ $status }}
    </div>
@endif
