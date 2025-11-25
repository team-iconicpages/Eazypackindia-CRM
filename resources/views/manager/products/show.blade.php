@extends('layouts.dashboard')

@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">{{ $product->name }}</h3>
            <p class="text-sm mt-1" style="color: #666;">Product Code: {{ $product->sku }}</p>
        </div>
        <a href="{{ route('manager.products.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">
            ← Back to Products
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Product Image -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h4 class="text-md font-semibold font-amaranth mb-4" style="color: #000000;">Product Image</h4>
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg">
            @else
                <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-500">No Image Available</span>
                </div>
            @endif
            
            @if($product->gallery_images && count($product->gallery_images) > 0)
                <div class="mt-4">
                    <h5 class="text-sm font-semibold mb-2" style="color: #000000;">Gallery Images</h5>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->gallery_images as $galleryImage)
                            <img src="{{ Storage::url($galleryImage) }}" alt="Gallery Image" class="w-full h-20 object-cover rounded">
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="space-y-6">
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <h4 class="text-md font-semibold font-amaranth mb-4" style="color: #000000;">Product Information</h4>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">Name</p>
                        <p class="text-base" style="color: #000000;">{{ $product->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">SKU / Product Code</p>
                        <p class="text-base" style="color: #000000;">{{ $product->sku }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">Category</p>
                        <p class="text-base" style="color: #000000;">{{ $product->category ? $product->category->name : 'Uncategorized' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">Product Type</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $product->product_type === 'variable' ? '#3b82f6' : '#6bc94f' }}; color: #ffffff;">
                            {{ ucfirst($product->product_type) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">Regular Price</p>
                        <p class="text-lg font-semibold" style="color: #6bc94f;">₹{{ number_format($product->regular_price, 2) }}</p>
                    </div>
                    @if($product->sale_price)
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">Sale Price</p>
                        <p class="text-lg font-semibold" style="color: #6bc94f;">₹{{ number_format($product->sale_price, 2) }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm font-medium" style="color: #666;">Stock Status</p>
                        <div class="flex items-center space-x-4">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $product->is_active ? '#6bc94f' : '#999' }}; color: #ffffff;">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            @if($product->manage_stock)
                                <span class="text-sm" style="color: #000000;">Stock: {{ $product->stock_quantity }}</span>
                            @else
                                <span class="text-sm" style="color: #666;">Stock Management: Disabled</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if($product->description || $product->short_description)
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <h4 class="text-md font-semibold font-amaranth mb-4" style="color: #000000;">Description</h4>
                @if($product->short_description)
                    <p class="text-sm mb-3" style="color: #000000;">{{ $product->short_description }}</p>
                @endif
                @if($product->description)
                    <div class="text-sm" style="color: #000000;">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    @if($product->product_type === 'variable' && $product->variations->count() > 0)
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h4 class="text-md font-semibold font-amaranth mb-4" style="color: #000000;">Product Variations</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($product->variations as $variation)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $variation->sku }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $variation->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                            ₹{{ number_format($variation->regular_price, 2) }}
                            @if($variation->sale_price)
                                <div class="text-xs" style="color: #6bc94f;">Sale: ₹{{ number_format($variation->sale_price, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                            {{ $variation->manage_stock ? $variation->stock_quantity : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $variation->is_active ? '#6bc94f' : '#999' }}; color: #ffffff;">
                                {{ $variation->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($product->attributes && $product->attributes->count() > 0)
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h4 class="text-md font-semibold font-amaranth mb-4" style="color: #000000;">Attributes</h4>
        <div class="flex flex-wrap gap-2">
            @foreach($product->attributes as $attribute)
                <span class="px-3 py-1 rounded-full text-sm" style="background-color: rgba(107, 201, 79, 0.1); color: #000000;">
                    {{ $attribute->name }}
                </span>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

