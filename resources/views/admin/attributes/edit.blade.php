@extends('layouts.dashboard')

@section('title', 'Edit Attribute')
@section('page-title', 'Edit Attribute')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Attribute Information</h3>
        
        <form method="POST" action="{{ route('admin.attributes.update', $attribute) }}">
            @csrf
            @method('PATCH')

            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="name" :value="__('Attribute Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $attribute->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="type" :value="__('Attribute Type')" />
                        <select id="type" name="type" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                            <option value="select" {{ old('type', $attribute->type) == 'select' ? 'selected' : '' }}>Select (Dropdown)</option>
                            <option value="text" {{ old('type', $attribute->type) == 'text' ? 'selected' : '' }}>Text</option>
                            <option value="color" {{ old('type', $attribute->type) == 'color' ? 'selected' : '' }}>Color</option>
                            <option value="image" {{ old('type', $attribute->type) == 'image' ? 'selected' : '' }}>Image</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="sort_order" :value="__('Sort Order')" />
                        <x-text-input id="sort_order" class="block mt-1 w-full" type="number" name="sort_order" min="0" :value="old('sort_order', $attribute->sort_order)" />
                        <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
                    </div>

                    <div class="flex items-center mt-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_required" value="1" {{ old('is_required', $attribute->is_required) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">Required</span>
                        </label>
                        <x-input-error :messages="$errors->get('is_required')" class="mt-2" />
                    </div>
                </div>

                <!-- Attribute Values -->
                <div>
                    <x-input-label :value="__('Attribute Values')" />
                    <p class="text-xs mb-2" style="color: #666;">Add one value per line (for select, color, image types)</p>
                    <div id="values-container" class="space-y-2">
                        @if($attribute->values->count() > 0)
                            @foreach($attribute->values as $value)
                            <div class="flex gap-2">
                                <x-text-input type="text" name="values[]" class="flex-1" :value="$value->value" />
                                <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #ef4444; color: #ffffff;">Remove</button>
                            </div>
                            @endforeach
                        @else
                            <div class="flex gap-2">
                                <x-text-input type="text" name="values[]" class="flex-1" placeholder="Enter value" />
                                <button type="button" onclick="addValueField()" class="px-3 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">+ Add</button>
                            </div>
                        @endif
                    </div>
                    <x-input-error :messages="$errors->get('values')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('admin.attributes.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</a>
                <x-primary-button>Update Attribute</x-primary-button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function addValueField() {
    const container = document.getElementById('values-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="values[]" class="flex-1 rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" placeholder="Enter value" />
        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #ef4444; color: #ffffff;">Remove</button>
    `;
    container.appendChild(div);
}
</script>
@endpush
@endsection
