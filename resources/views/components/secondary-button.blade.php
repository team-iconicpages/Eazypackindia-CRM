<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 border rounded-md font-semibold text-xs uppercase tracking-widest shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 hover:opacity-80']) }} style="background-color: #ffffff; border-color: #6bc94f; color: #000000;">
    {{ $slot }}
</button>
