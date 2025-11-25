@extends('layouts.dashboard')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Product Information</h3>
        
        <form method="POST" action="{{ route('manager.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="name" :value="__('Product Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sku" :value="__('Product Code')" />
                        <x-text-input id="sku" class="block mt-1 w-full" type="text" name="sku" :value="old('sku', $product->sku)" required />
                        <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select id="category_id" name="category_id" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="product_type" :value="__('Product Type')" />
                        <select id="product_type" name="product_type" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                            <option value="simple" {{ old('product_type', $product->product_type) == 'simple' ? 'selected' : '' }}>Simple Product</option>
                            <option value="variable" {{ old('product_type', $product->product_type) == 'variable' ? 'selected' : '' }}>Variable Product</option>
                        </select>
                        <x-input-error :messages="$errors->get('product_type')" class="mt-2" />
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <textarea id="short_description" name="short_description" rows="2" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">{{ old('short_description', $product->short_description) }}</textarea>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="4" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">{{ old('description', $product->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Pricing -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="regular_price" :value="__('Regular Price (₹)')" />
                        <x-text-input id="regular_price" class="block mt-1 w-full" type="number" name="regular_price" step="0.01" min="0" :value="old('regular_price', $product->regular_price)" required />
                        <x-input-error :messages="$errors->get('regular_price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sale_price" :value="__('Sale Price (₹)')" />
                        <x-text-input id="sale_price" class="block mt-1 w-full" type="number" name="sale_price" step="0.01" min="0" :value="old('sale_price', $product->sale_price)" />
                        <x-input-error :messages="$errors->get('sale_price')" class="mt-2" />
                    </div>
                </div>

                <!-- Stock Management -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="stock_quantity" :value="__('Stock Quantity')" />
                        <x-text-input id="stock_quantity" class="block mt-1 w-full" type="number" name="stock_quantity" min="0" :value="old('stock_quantity', $product->stock_quantity)" />
                        <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                    </div>

                    <div class="flex items-center space-x-4 mt-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="manage_stock" value="1" {{ old('manage_stock', $product->manage_stock) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">Manage Stock</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="stock_status" value="1" {{ old('stock_status', $product->stock_status) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
                            <span class="ms-2 text-sm" style="color: #000000;">In Stock</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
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
                            <input type="checkbox" name="attributes[]" value="{{ $attribute->id }}" {{ in_array($attribute->id, old('attributes', $product->attributes->pluck('id')->toArray())) ? 'checked' : '' }} class="rounded" style="accent-color: #6bc94f;">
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
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded">
                            </div>
                        @endif
                        <input type="file" id="image" name="image" accept="image/*" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <p class="mt-1 text-xs" style="color: #666;">Max size: 2MB. Formats: JPG, PNG, GIF</p>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gallery_images" :value="__('Gallery Images')" />
                        @if($product->gallery_images && count($product->gallery_images) > 0)
                            <div class="mb-2 flex space-x-2">
                                @foreach($product->gallery_images as $galleryImage)
                                    <img src="{{ Storage::url($galleryImage) }}" alt="Gallery" class="h-20 w-20 object-cover rounded">
                                @endforeach
                            </div>
                        @endif
                        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <p class="mt-1 text-xs" style="color: #666;">Multiple images allowed</p>
                        <x-input-error :messages="$errors->get('gallery_images')" class="mt-2" />
                    </div>
                </div>

                <!-- Dimensions -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <x-input-label for="weight" :value="__('Weight (kg)')" />
                        <x-text-input id="weight" class="block mt-1 w-full" type="number" name="weight" step="0.01" min="0" :value="old('weight', $product->weight)" />
                        <x-input-error :messages="$errors->get('weight')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="length" :value="__('Length (cm)')" />
                        <x-text-input id="length" class="block mt-1 w-full" type="number" name="length" step="0.01" min="0" :value="old('length', $product->length)" />
                        <x-input-error :messages="$errors->get('length')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="width" :value="__('Width (cm)')" />
                        <x-text-input id="width" class="block mt-1 w-full" type="number" name="width" step="0.01" min="0" :value="old('width', $product->width)" />
                        <x-input-error :messages="$errors->get('width')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="height" :value="__('Height (cm)')" />
                        <x-text-input id="height" class="block mt-1 w-full" type="number" name="height" step="0.01" min="0" :value="old('height', $product->height)" />
                        <x-input-error :messages="$errors->get('height')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('manager.products.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</a>
                <x-primary-button>Update Product</x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection

