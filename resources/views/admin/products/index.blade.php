@extends('layouts.dashboard')

@section('title', 'Products Management')
@section('page-title', 'Products Management')

@push('styles')
<style>
    .glass-effect {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
    
    .product-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(107, 201, 79, 0.15);
    }
    
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    
    .loading-overlay.active {
        display: flex;
    }
    
    .loading-content {
        background: white;
        padding: 2rem;
        border-radius: 0.5rem;
        text-align: center;
        min-width: 300px;
    }
    
    .progress-bar-container {
        width: 100%;
        height: 8px;
        background-color: rgba(107, 201, 79, 0.2);
        border-radius: 4px;
        overflow: hidden;
        margin-top: 1rem;
    }
    
    .progress-bar {
        height: 100%;
        background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">All Products</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage your product inventory</p>
        </div>
        <div class="flex space-x-2">
            <button onclick="exportProducts()" id="exportBtn" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80 flex items-center" style="border: 1px solid #6bc94f; color: #000000;">
                <svg id="exportIcon" class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span id="exportText">Export</span>
                <svg id="exportSpinner" class="hidden w-4 h-4 inline mr-1 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
            <a href="{{ route('admin.products.import') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                Import
            </a>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Categories</a>
            <a href="{{ route('admin.attributes.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Attributes</a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                + Add New Product
            </a>
        </div>
    </div>

    <!-- Products with Pending Deletion Requests -->
    @php
        $pendingDeletions = \App\Models\ProductDeletionRequest::with(['product', 'requestedBy'])
            ->where('status', 'pending')
            ->latest()
            ->get();
    @endphp

    @if($pendingDeletions->count() > 0)
    <div class="rounded-lg shadow overflow-hidden" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="px-6 py-4 border-b flex items-center justify-between" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Products Under Deletion Review</h3>
            <a href="{{ route('admin.product-deletions.index') }}" class="text-sm hover:opacity-80" style="color: #6bc94f;">View All Requests →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Requested By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Request Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($pendingDeletions as $request)
                    <tr class="hover:opacity-80" style="background-color: rgba(255, 193, 7, 0.05);">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                            {{ $request->product->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->product->sku }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->requestedBy->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #f59e0b; color: #ffffff;">
                                Under Review
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="{{ route('admin.product-deletions.index') }}" class="hover:opacity-80" style="color: #6bc94f;">Review →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Filters Section -->
    <form method="GET" action="{{ route('admin.products.index') }}" id="filterForm">
        <!-- Desktop Filters -->
        <div class="hidden lg:flex items-center gap-4 mb-4 p-4 rounded-lg glass-effect border border-opacity-20" style="border-color: #6bc94f; background: rgba(255, 255, 255, 0.95);">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..." class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
            </div>
            <select name="category_id" class="px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" class="px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <select name="product_type" class="px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                <option value="">All Types</option>
                <option value="simple" {{ request('product_type') == 'simple' ? 'selected' : '' }}>Simple</option>
                <option value="variable" {{ request('product_type') == 'variable' ? 'selected' : '' }}>Variable</option>
            </select>
            <button type="submit" class="px-6 py-2 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:shadow-lg transform hover:-translate-y-0.5" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                Filter
            </button>
            @if(request()->hasAny(['search', 'category_id', 'status', 'product_type']))
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                    Clear
                </a>
            @endif
        </div>
        
        <!-- Mobile Filter Button -->
        <div class="lg:hidden mb-4">
            <button type="button" onclick="toggleMobileFilters()" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md glass-effect border border-opacity-20" style="border-color: #6bc94f; background: rgba(255, 255, 255, 0.95); color: #000000;">
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filters
                    @if(request()->hasAny(['search', 'category_id', 'status', 'product_type']))
                        <span class="px-2 py-0.5 rounded-full text-xs" style="background-color: #6bc94f; color: #ffffff;">Active</span>
                    @endif
                </span>
                <svg id="filterToggleIcon" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            <!-- Mobile Filter Content -->
            <div id="mobileFilters" class="hidden mt-2 p-4 rounded-lg glass-effect border border-opacity-20 space-y-3 animate-fade-in-up" style="border-color: #6bc94f; background: rgba(255, 255, 255, 0.95);">
                <div>
                    <label class="block text-xs font-semibold mb-2" style="color: #000000;">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..." class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-2" style="color: #000000;">Category</label>
                    <select name="category_id" class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-2" style="color: #000000;">Status</label>
                    <select name="status" class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-2" style="color: #000000;">Product Type</label>
                    <select name="product_type" class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                        <option value="">All Types</option>
                        <option value="simple" {{ request('product_type') == 'simple' ? 'selected' : '' }}>Simple</option>
                        <option value="variable" {{ request('product_type') == 'variable' ? 'selected' : '' }}>Variable</option>
                    </select>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:shadow-lg" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                        Apply Filters
                    </button>
                    @if(request()->hasAny(['search', 'category_id', 'status', 'product_type']))
                        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    <!-- Bulk Actions -->
    <div id="bulkActions" class="hidden mb-4 rounded-lg shadow p-4" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium" style="color: #000000;">
                <span id="selectedCount">0</span> product(s) selected
            </span>
            <div class="flex gap-2">
                <button onclick="selectAll()" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #6bc94f;">
                    Select All
                </button>
                <button onclick="deselectAll()" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #999; color: #999;">
                    Deselect All
                </button>
                <button onclick="bulkDelete()" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90" style="background-color: #ef4444;">
                    Delete Selected
                </button>
            </div>
        </div>
    </div>

    <form id="bulkDeleteForm" method="POST" action="{{ route('admin.products.bulk-delete') }}">
        @csrf
        @method('DELETE')
        <input type="hidden" name="product_ids" id="productIds" value="">
        
        <div class="rounded-lg shadow overflow-hidden" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y">
                    <thead style="background-color: rgba(107, 201, 79, 0.1);">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Product Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($products as $product)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" name="selected_products[]" value="{{ $product->id }}" class="product-checkbox" onchange="updateBulkActions()">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded">
                            @else
                                <div class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                                    <span class="text-xs" style="color: #999;">No Image</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                            {{ $product->name }}
                            @if($product->category)
                                <div class="text-xs" style="color: #666;">{{ $product->category->name }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $product->sku }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $product->product_type === 'variable' ? '#3b82f6' : '#6bc94f' }}; color: #ffffff;">
                                {{ ucfirst($product->product_type) }}
                            </span>
                            @if($product->product_type === 'variable')
                                <div class="text-xs mt-1" style="color: #666;">{{ $product->variations->count() }} variations</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                            ₹{{ number_format($product->price, 2) }}
                            @if($product->sale_price)
                                <div class="text-xs line-through" style="color: #999;">₹{{ number_format($product->regular_price, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                            @if($product->manage_stock)
                                {{ $product->stock_quantity }}
                            @else
                                <span class="text-xs" style="color: #999;">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $product->is_active ? '#6bc94f' : '#999' }}; color: #ffffff;">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="hover:opacity-80" style="color: #6bc94f;">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')" class="hover:opacity-80" style="color: #ef4444;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-sm" style="color: #000000;">No products found. <a href="{{ route('admin.products.create') }}" style="color: #6bc94f;">Create your first product</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Mobile Card View -->
        <div class="lg:hidden mobile-container px-4 py-3 space-y-3">
            @forelse($products as $index => $product)
            <div class="mobile-card animate-fade-in-up" style="animation-delay: {{ $index * 0.03 }}s;">
                <div class="flex items-start gap-3 mb-3">
                    <input type="checkbox" name="selected_products[]" value="{{ $product->id }}" class="product-checkbox mt-1 w-5 h-5 rounded border-2 border-gray-300 text-green-600 focus:ring-green-500" onchange="updateBulkActions()">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-24 w-24 object-cover rounded-xl flex-shrink-0 shadow-sm">
                    @else
                        <div class="h-24 w-24 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-10 h-10" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h4 class="mobile-title mb-1" style="color: #000000;">{{ $product->name }}</h4>
                        @if($product->category)
                            <p class="mobile-subtitle mb-2">{{ $product->category->name }}</p>
                        @endif
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            <span class="mobile-badge" style="background-color: #f3f4f6; color: #374151; font-size: 11px;">{{ $product->sku }}</span>
                            <span class="mobile-badge" style="background: linear-gradient(135deg, {{ $product->product_type === 'variable' ? '#3b82f6' : '#6bc94f' }} 0%, {{ $product->product_type === 'variable' ? '#2563eb' : '#5ab83d' }} 100%); color: #ffffff;">
                                {{ ucfirst($product->product_type) }}
                            </span>
                            @if($product->product_type === 'variable')
                                <span class="mobile-badge" style="background-color: #dbeafe; color: #3b82f6;">{{ $product->variations->count() }} variations</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b" style="border-color: rgba(0, 0, 0, 0.06);">
                    <div>
                        <p class="mobile-subtitle mb-1.5">Price</p>
                        <p class="mobile-text font-bold" style="color: #000000; font-size: 16px;">₹{{ number_format($product->price, 2) }}</p>
                        @if($product->sale_price)
                            <p class="text-xs line-through mt-0.5" style="color: #999;">₹{{ number_format($product->regular_price, 2) }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="mobile-subtitle mb-1.5">Stock</p>
                        @if($product->manage_stock)
                            <p class="mobile-text font-semibold" style="color: #000000; font-size: 16px;">{{ $product->stock_quantity }}</p>
                        @else
                            <p class="text-xs mt-1" style="color: #999;">N/A</p>
                        @endif
                    </div>
                </div>
                
                <div class="flex items-center justify-between mb-4">
                    <span class="mobile-badge" style="background: linear-gradient(135deg, {{ $product->is_active ? '#6bc94f' : '#999' }} 0%, {{ $product->is_active ? '#5ab83d' : '#777' }} 100%); color: #ffffff;">
                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    @if($product->product_type === 'variable')
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" style="background-color: #dbeafe; color: #3b82f6;">{{ $product->variations->count() }} variations</span>
                    @endif
                </div>
                
                <div class="flex items-center gap-2 pt-3">
                    <a href="{{ route('admin.products.show', $product) }}" class="flex-1 mobile-btn text-center" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; border: 1.5px solid rgba(107, 201, 79, 0.3);">
                        View
                    </a>
                    <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 mobile-btn text-center" style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1.5px solid rgba(59, 130, 246, 0.3);">
                        Edit
                    </a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this product?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full mobile-btn" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1.5px solid rgba(239, 68, 68, 0.3);">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <div class="flex flex-col items-center gap-3">
                    <svg class="w-16 h-16" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-sm font-medium" style="color: #666;">No products found.</p>
                    <a href="{{ route('admin.products.create') }}" class="text-sm hover:opacity-80" style="color: #6bc94f;">Create your first product</a>
                </div>
            </div>
            @endforelse
        </div>
        
        <div class="px-6 py-4 border-t" style="border-color: #6bc94f;">
            {{ $products->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleMobileFilters() {
    const filters = document.getElementById('mobileFilters');
    const icon = document.getElementById('filterToggleIcon');
    filters.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}

// Bulk delete functionality
function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    
    if (checkboxes.length > 0) {
        bulkActions.classList.remove('hidden');
        selectedCount.textContent = checkboxes.length;
    } else {
        bulkActions.classList.add('hidden');
    }
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = true;
    }
    updateBulkActions();
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = false;
    }
    updateBulkActions();
}

function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateBulkActions();
}

function bulkDelete() {
    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one product to delete.');
        return;
    }
    
    if (!confirm(`Are you sure you want to delete ${checkboxes.length} product(s)? This action cannot be undone.`)) {
        return;
    }
    
    const productIds = Array.from(checkboxes).map(cb => cb.value).join(',');
    document.getElementById('productIds').value = productIds;
    document.getElementById('bulkDeleteForm').submit();
}

function exportProducts() {
    const exportBtn = document.getElementById('exportBtn');
    const exportIcon = document.getElementById('exportIcon');
    const exportText = document.getElementById('exportText');
    const exportSpinner = document.getElementById('exportSpinner');
    const loadingOverlay = document.getElementById('exportLoadingOverlay');
    const progressBar = document.getElementById('exportProgressBar');
    
    // Show loading state
    exportBtn.disabled = true;
    exportIcon.classList.add('hidden');
    exportSpinner.classList.remove('hidden');
    exportText.textContent = 'Exporting...';
    loadingOverlay.classList.add('active');
    
    // Simulate progress
    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += 10;
        if (progress <= 90) {
            progressBar.style.width = progress + '%';
        }
    }, 200);
    
    // Start export
    window.location.href = '{{ route("admin.products.export") }}';
    
    // Reset after a delay (file download should start)
    setTimeout(() => {
        clearInterval(progressInterval);
        progressBar.style.width = '100%';
        
        setTimeout(() => {
            exportBtn.disabled = false;
            exportIcon.classList.remove('hidden');
            exportSpinner.classList.add('hidden');
            exportText.textContent = 'Export';
            loadingOverlay.classList.remove('active');
            progressBar.style.width = '0%';
        }, 1000);
    }, 2000);
}
</script>
@endpush

<!-- Export Loading Overlay -->
<div id="exportLoadingOverlay" class="loading-overlay">
    <div class="loading-content">
        <svg class="animate-spin h-12 w-12 mx-auto mb-4" style="color: #6bc94f;" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <h3 class="text-lg font-semibold mb-2" style="color: #000000;">Exporting Products</h3>
        <p class="text-sm mb-4" style="color: #666;">Please wait while we prepare your export file...</p>
        <div class="progress-bar-container">
            <div id="exportProgressBar" class="progress-bar"></div>
        </div>
    </div>
</div>
@endsection
