@extends('layouts.dashboard')

@section('title', 'Create Product')
@section('page-title', 'Create New Product')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Product Information</h3>
        
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="space-y-6">
                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="name" :value="__('Product Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sku" :value="__('Product Code')" />
                        <x-text-input id="sku" class="block mt-1 w-full" type="text" name="sku" :value="old('sku')" required />
                        <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select id="category_id" name="category_id" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="product_type" :value="__('Product Type')" />
                        <select id="product_type" name="product_type" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                            <option value="simple" {{ old('product_type', 'simple') == 'simple' ? 'selected' : '' }}>Simple Product</option>
                            <option value="variable" {{ old('product_type') == 'variable' ? 'selected' : '' }}>Variable Product</option>
                        </select>
                        <x-input-error :messages="$errors->get('product_type')" class="mt-2" />
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <textarea id="short_description" name="short_description" rows="2" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">{{ old('short_description') }}</textarea>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="4" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Pricing -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="regular_price" :value="__('Regular Price (₹)')" />
                        <x-text-input id="regular_price" class="block mt-1 w-full" type="number" name="regular_price" step="0.01" min="0" :value="old('regular_price', 0)" required />
                        <x-input-error :messages="$errors->get('regular_price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sale_price" :value="__('Sale Price (₹)')" />
                        <x-text-input id="sale_price" class="block mt-1 w-full" type="number" name="sale_price" step="0.01" min="0" :value="old('sale_price')" />
                        <x-input-error :messages="$errors->get('sale_price')" class="mt-2" />
                    </div>
                </div>

                <!-- Stock Management -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="stock_quantity" :value="__('Stock Quantity')" />
                        <x-text-input id="stock_quantity" class="block mt-1 w-full" type="number" name="stock_quantity" min="0" :value="old('stock_quantity', 0)" />
                        <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                    </div>

                    <div class="flex items-center space-x-4 mt-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="manage_stock" value="1" {{ old('manage_stock', true) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">Manage Stock</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="stock_status" value="1" {{ old('stock_status', true) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">In Stock</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">Active</span>
                        </label>
                    </div>
                </div>

                <!-- Attributes -->
                @if($attributes->count() > 0)
                <div>
                    <x-input-label :value="__('Attributes')" />
                    <div class="mt-2 space-y-2">
                        @foreach($attributes as $attribute)
                        <label class="inline-flex items-center mr-4">
                            <input type="checkbox" name="attributes[]" value="{{ $attribute->id }}" {{ in_array($attribute->id, old('attributes', [])) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">{{ $attribute->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('attributes')" class="mt-2" />
                </div>
                @endif

                <!-- Images -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="image" :value="__('Product Image')" />
                        <input type="file" id="image" name="image" accept="image/*" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <p class="mt-1 text-xs" style="color: #666;">Max size: 2MB. Formats: JPG, PNG, GIF</p>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gallery_images" :value="__('Gallery Images')" />
                        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <p class="mt-1 text-xs" style="color: #666;">Multiple images allowed</p>
                        <x-input-error :messages="$errors->get('gallery_images')" class="mt-2" />
                    </div>
                </div>

                <!-- Dimensions -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <x-input-label for="weight" :value="__('Weight (kg)')" />
                        <x-text-input id="weight" class="block mt-1 w-full" type="number" name="weight" step="0.01" min="0" :value="old('weight')" />
                        <x-input-error :messages="$errors->get('weight')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="length" :value="__('Length (cm)')" />
                        <x-text-input id="length" class="block mt-1 w-full" type="number" name="length" step="0.01" min="0" :value="old('length')" />
                        <x-input-error :messages="$errors->get('length')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="width" :value="__('Width (cm)')" />
                        <x-text-input id="width" class="block mt-1 w-full" type="number" name="width" step="0.01" min="0" :value="old('width')" />
                        <x-input-error :messages="$errors->get('width')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="height" :value="__('Height (cm)')" />
                        <x-text-input id="height" class="block mt-1 w-full" type="number" name="height" step="0.01" min="0" :value="old('height')" />
                        <x-input-error :messages="$errors->get('height')" class="mt-2" />
                    </div>
                </div>

                <!-- Variations Section (for variable products) -->
                <div id="variations-section" style="display: none;">
                    <div class="border-t pt-4 mt-4" style="border-color: #6bc94f;">
                        <h4 class="text-md font-semibold font-amaranth mb-4" style="color: #000000;">Product Variations</h4>
                        <p class="text-sm mb-4" style="color: #666;">Variations will be added after product creation. You can add them in the edit page.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</a>
                <x-primary-button>Create Product</x-primary-button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('product_type').addEventListener('change', function() {
    const variationsSection = document.getElementById('variations-section');
    if (this.value === 'variable') {
        variationsSection.style.display = 'block';
    } else {
        variationsSection.style.display = 'none';
    }
});

// Trigger on page load
document.addEventListener('DOMContentLoaded', function() {
    const productType = document.getElementById('product_type');
    if (productType.value === 'variable') {
        document.getElementById('variations-section').style.display = 'block';
    }
});
</script>
@endpush
@endsection
