@props(['disabled' => false])

@php
    $inputId = $attributes->get('id', 'password-' . uniqid());
@endphp

<div class="relative">
    <input 
        @disabled($disabled) 
        {{ $attributes->merge(['class' => 'rounded-md shadow-sm focus:outline-none pr-10', 'id' => $inputId]) }} 
        style="border-color: #6bc94f; color: #000000; background-color: #ffffff;"
    />
    <button 
        type="button"
        class="absolute inset-y-0 right-0 flex items-center pr-3 hover:opacity-80 focus:outline-none"
        onclick="togglePasswordVisibility('{{ $inputId }}')"
        style="color: #6bc94f;"
        tabindex="-1"
    >
        <svg id="eye-icon-{{ $inputId }}" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
        </svg>
        <svg id="eye-off-icon-{{ $inputId }}" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
        </svg>
    </button>
</div>

@once
@push('scripts')
<script>
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const eyeIcon = document.getElementById('eye-icon-' + inputId);
    const eyeOffIcon = document.getElementById('eye-off-icon-' + inputId);
    
    if (input && eyeIcon && eyeOffIcon) {
        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.classList.add('hidden');
            eyeOffIcon.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeIcon.classList.remove('hidden');
            eyeOffIcon.classList.add('hidden');
        }
    }
}
</script>
@endpush
@endonce

