@extends('layouts.dashboard')

@section('title', 'Products')
@section('page-title', 'Products')

@push('styles')
<style>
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
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
    
    .animate-slide-in-right {
        animation: slideInRight 0.4s ease-out;
    }
    
    .animate-scale-in {
        animation: scaleIn 0.3s ease-out;
    }
    
    .product-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(107, 201, 79, 0.15);
    }
    
    .table-row {
        transition: background-color 0.2s ease;
    }
    
    .table-row:hover {
        background-color: rgba(107, 201, 79, 0.03) !important;
    }
    
    .badge {
        transition: all 0.2s ease;
    }
    
    .badge:hover {
        transform: scale(1.05);
    }
    
    .btn-modern {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .btn-modern::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-modern:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .modal-backdrop {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
    
    .glass-effect {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
</style>
@endpush

@section('content')
<div class="space-y-6 animate-fade-in-up">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 animate-slide-in-right">
        <div>
            <h3 class="text-2xl font-bold font-amaranth" style="color: #000000;">All Products</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage and organize your product inventory</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('manager.products.import') }}" class="btn-modern px-6 py-3 rounded-lg text-sm font-semibold text-white shadow-lg hover:shadow-xl transform hover:-translate-y-0.5" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                <span class="relative z-10 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    Import CSV
                </span>
            </a>
            <a href="{{ route('manager.products.create') }}" class="btn-modern px-6 py-3 rounded-lg text-sm font-semibold text-white shadow-lg hover:shadow-xl transform hover:-translate-y-0.5" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
            <span class="relative z-10 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Product
            </span>
        </a>
    </div>

    <!-- Products with Deletion Requests -->
    @php
        $pendingDeletions = \App\Models\ProductDeletionRequest::with('product')
            ->where('requested_by', auth()->id())
            ->where('status', 'pending')
            ->get();
        $rejectedDeletions = \App\Models\ProductDeletionRequest::with('product')
            ->where('requested_by', auth()->id())
            ->where('status', 'rejected')
            ->latest()
            ->get();
    @endphp

    @if($pendingDeletions->count() > 0 || $rejectedDeletions->count() > 0)
    <div class="rounded-xl shadow-lg overflow-hidden glass-effect border border-opacity-20 animate-scale-in" style="border-color: #6bc94f;">
        <div class="px-6 py-4 border-b bg-gradient-to-r" style="border-color: #6bc94f; background: linear-gradient(135deg, rgba(107, 201, 79, 0.1) 0%, rgba(107, 201, 79, 0.05) 100%);">
            <h3 class="text-lg font-semibold font-amaranth flex items-center gap-2" style="color: #000000;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Products Under Deletion Review
            </h3>
        </div>
        
        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background: linear-gradient(135deg, rgba(107, 201, 79, 0.15) 0%, rgba(107, 201, 79, 0.08) 100%);">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Product</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">SKU</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Request Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Reason</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-opacity-20" style="background-color: #ffffff;">
                    @foreach($pendingDeletions as $index => $request)
                    <tr class="table-row" style="background-color: rgba(255, 193, 7, 0.05); animation-delay: {{ $index * 0.1 }}s;">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold" style="color: #000000;">{{ $request->product->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono" style="color: #666;">{{ $request->product->sku }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #666;">{{ $request->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge px-3 py-1.5 inline-flex text-xs font-bold rounded-full shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: #ffffff;">
                                Under Review
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm" style="color: #666;">{{ $request->reason ?? 'No reason provided' }}</td>
                    </tr>
                    @endforeach
                    @foreach($rejectedDeletions as $index => $request)
                    <tr class="table-row" style="background-color: rgba(239, 68, 68, 0.05); animation-delay: {{ ($pendingDeletions->count() + $index) * 0.1 }}s;">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold" style="color: #000000;">{{ $request->product->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono" style="color: #666;">{{ $request->product->sku }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #666;">{{ $request->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge px-3 py-1.5 inline-flex text-xs font-bold rounded-full shadow-sm" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff;">
                                Rejected
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm" style="color: #666;">
                            {{ $request->reason ?? 'No reason provided' }}
                            @if($request->admin_notes)
                                <div class="text-xs mt-1 italic" style="color: #999;">Admin Note: {{ $request->admin_notes }}</div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Mobile Card View -->
        <div class="lg:hidden p-4 space-y-4">
            @foreach($pendingDeletions as $index => $request)
            <div class="product-card rounded-lg p-4 border animate-fade-in-up" style="background-color: rgba(255, 193, 7, 0.05); border-color: rgba(245, 158, 11, 0.3); animation-delay: {{ $index * 0.1 }}s;">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="text-sm font-bold mb-1" style="color: #000000;">{{ $request->product->name }}</h4>
                        <p class="text-xs font-mono mb-2" style="color: #666;">SKU: {{ $request->product->sku }}</p>
                    </div>
                    <span class="badge px-3 py-1.5 inline-flex text-xs font-bold rounded-full shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: #ffffff;">
                        Under Review
                    </span>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" style="color: #666;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span style="color: #666;">{{ $request->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div>
                        <span class="font-semibold" style="color: #000000;">Reason: </span>
                        <span style="color: #666;">{{ $request->reason ?? 'No reason provided' }}</span>
                    </div>
                </div>
            </div>
            @endforeach
            @foreach($rejectedDeletions as $index => $request)
            <div class="product-card rounded-lg p-4 border animate-fade-in-up" style="background-color: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.3); animation-delay: {{ ($pendingDeletions->count() + $index) * 0.1 }}s;">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="text-sm font-bold mb-1" style="color: #000000;">{{ $request->product->name }}</h4>
                        <p class="text-xs font-mono mb-2" style="color: #666;">SKU: {{ $request->product->sku }}</p>
                    </div>
                    <span class="badge px-3 py-1.5 inline-flex text-xs font-bold rounded-full shadow-sm" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff;">
                        Rejected
                    </span>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" style="color: #666;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span style="color: #666;">{{ $request->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div>
                        <span class="font-semibold" style="color: #000000;">Reason: </span>
                        <span style="color: #666;">{{ $request->reason ?? 'No reason provided' }}</span>
                    </div>
                    @if($request->admin_notes)
                    <div class="mt-2 p-2 rounded bg-gray-50">
                        <span class="font-semibold" style="color: #000000;">Admin Note: </span>
                        <span class="italic" style="color: #666;">{{ $request->admin_notes }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Filters Section -->
    <form method="GET" action="{{ route('manager.products.index') }}" id="filterForm">
        <!-- Desktop Filters -->
        <div class="hidden lg:flex items-center gap-3 mb-6 p-5 rounded-xl shadow-sm border" style="border-color: rgba(107, 201, 79, 0.3); background: #ffffff;">
            <div class="flex-1 min-w-0">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..." class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 transition-all" style="border-color: rgba(107, 201, 79, 0.3); color: #000000; focus:ring-color: rgba(107, 201, 79, 0.5);">
            </div>
            <select name="category_id" class="px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 transition-all bg-white" style="border-color: rgba(107, 201, 79, 0.3); color: #000000; min-width: 180px;">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" class="px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 transition-all bg-white" style="border-color: rgba(107, 201, 79, 0.3); color: #000000; min-width: 150px;">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <select name="product_type" class="px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 transition-all bg-white" style="border-color: rgba(107, 201, 79, 0.3); color: #000000; min-width: 150px;">
                <option value="">All Types</option>
                <option value="simple" {{ request('product_type') == 'simple' ? 'selected' : '' }}>Simple</option>
                <option value="variable" {{ request('product_type') == 'variable' ? 'selected' : '' }}>Variable</option>
            </select>
            <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:shadow-lg hover:opacity-90 whitespace-nowrap" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filter
                </span>
            </button>
            @if(request()->hasAny(['search', 'category_id', 'status', 'product_type']))
                <a href="{{ route('manager.products.index') }}" class="px-6 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md whitespace-nowrap" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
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
                        <a href="{{ route('manager.products.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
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
                    Request Deletion
                </button>
            </div>
        </div>
    </div>

    <form id="bulkDeleteForm" method="POST" action="{{ route('manager.products.bulk-delete') }}">
        @csrf
        @method('DELETE')
        <input type="hidden" name="product_ids" id="productIds" value="">
        <input type="hidden" name="reason" id="bulkDeleteReason" value="Bulk deletion request">
        
        <div class="rounded-xl shadow-lg overflow-hidden border animate-scale-in" style="border-color: rgba(107, 201, 79, 0.3); background: #ffffff;">
            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full" style="border-collapse: separate; border-spacing: 0;">
                    <thead style="background: linear-gradient(135deg, rgba(107, 201, 79, 0.12) 0%, rgba(107, 201, 79, 0.06) 100%);">
                        <tr>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                            </th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Image</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Name</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Product Code</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Type</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Price</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Stock</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Status</th>
                            <th class="px-4 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #000000; border-bottom: 2px solid rgba(107, 201, 79, 0.3);">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-opacity-20" style="background-color: #ffffff;">
                    @forelse($products as $index => $product)
                    <tr class="table-row animate-fade-in-up hover:bg-gray-50 transition-colors duration-200" style="animation-delay: {{ $index * 0.05 }}s; border-bottom: 1px solid rgba(107, 201, 79, 0.1);">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <input type="checkbox" name="selected_products[]" value="{{ $product->id }}" class="product-checkbox w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer" onchange="updateBulkActions()">
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-14 w-14 object-cover rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border" style="border-color: rgba(107, 201, 79, 0.2);">
                            @else
                                <div class="h-14 w-14 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center shadow-sm border" style="border-color: rgba(107, 201, 79, 0.2);">
                                    <svg class="w-7 h-7" style="color: #999;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-sm font-semibold mb-1" style="color: #000000;">{{ $product->name }}</div>
                            @if($product->category)
                                <div class="text-xs px-2 py-0.5 rounded inline-block" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f;">{{ $product->category->name }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="text-sm font-mono px-2.5 py-1 rounded bg-gray-50 border" style="color: #000000; border-color: rgba(107, 201, 79, 0.2);">{{ $product->sku }}</span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="badge px-2.5 py-1 inline-flex text-xs font-bold rounded-full" style="background: linear-gradient(135deg, {{ $product->product_type === 'variable' ? '#3b82f6' : '#6bc94f' }} 0%, {{ $product->product_type === 'variable' ? '#2563eb' : '#5ab83d' }} 100%); color: #ffffff;">
                                {{ ucfirst($product->product_type) }}
                            </span>
                            @if($product->product_type === 'variable')
                                <div class="text-xs mt-1 px-2 py-0.5 rounded inline-block" style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6;">{{ $product->variations->count() }} variations</div>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold" style="color: #000000;">₹{{ number_format($product->price, 2) }}</div>
                            @if($product->sale_price)
                                <div class="text-xs line-through mt-0.5" style="color: #999;">₹{{ number_format($product->regular_price, 2) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if($product->manage_stock)
                                <span class="text-sm font-semibold px-2 py-1 rounded" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f;">{{ $product->stock_quantity }}</span>
                            @else
                                <span class="text-xs px-2 py-1 rounded bg-gray-50 border" style="color: #999; border-color: rgba(107, 201, 79, 0.2);">N/A</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="badge px-2.5 py-1 inline-flex text-xs font-bold rounded-full" style="background: linear-gradient(135deg, {{ $product->is_active ? '#6bc94f' : '#999' }} 0%, {{ $product->is_active ? '#5ab83d' : '#777' }} 100%); color: #ffffff;">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('manager.products.show', $product) }}" class="px-2.5 py-1.5 rounded text-xs font-medium transition-all duration-200 hover:opacity-80" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; border: 1px solid rgba(107, 201, 79, 0.3);">
                                    View
                                </a>
                                <a href="{{ route('manager.products.edit', $product) }}" class="px-2.5 py-1.5 rounded text-xs font-medium transition-all duration-200 hover:opacity-80" style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.3);">
                                    Edit
                                </a>
                                <button onclick="openDeleteModal({{ $product->id }}, '{{ $product->name }}')" class="px-2.5 py-1.5 rounded text-xs font-medium transition-all duration-200 hover:opacity-80" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3);">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <svg class="w-20 h-20" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <div class="text-center">
                                    <p class="text-base font-semibold mb-1" style="color: #333;">No products found</p>
                                    <p class="text-sm mb-4" style="color: #666;">Get started by creating your first product</p>
                                    <a href="{{ route('manager.products.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold text-white transition-all hover:shadow-lg hover:opacity-90" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Create Product
                                    </a>
                                </div>
                            </div>
                        </td>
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
                    <a href="{{ route('manager.products.show', $product) }}" class="flex-1 mobile-btn text-center" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; border: 1.5px solid rgba(107, 201, 79, 0.3);">
                        View
                    </a>
                    <a href="{{ route('manager.products.edit', $product) }}" class="flex-1 mobile-btn text-center" style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1.5px solid rgba(59, 130, 246, 0.3);">
                        Edit
                    </a>
                    <button onclick="openDeleteModal({{ $product->id }}, '{{ $product->name }}')" class="flex-1 mobile-btn" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1.5px solid rgba(239, 68, 68, 0.3);">
                        Delete
                    </button>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <div class="flex flex-col items-center gap-3">
                    <svg class="w-16 h-16" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-sm font-medium" style="color: #666;">No products found.</p>
                </div>
            </div>
            @endforelse
        </div>
        
        @if($products->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50" style="border-color: rgba(107, 201, 79, 0.2); border-top: 2px solid rgba(107, 201, 79, 0.3);">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full glass-effect animate-scale-in transform transition-all">
        <div class="px-6 py-5 border-b bg-gradient-to-r" style="border-color: #6bc94f; background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);">
            <h3 class="text-xl font-bold font-amaranth flex items-center gap-2" style="color: #000000;">
                <svg class="w-6 h-6" style="color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Delete Product
            </h3>
        </div>
        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="p-6">
                <p class="text-sm mb-4 leading-relaxed" style="color: #000000;">Are you sure you want to delete <strong id="productName" class="font-semibold"></strong>? This action requires admin approval.</p>
                <div class="mb-4">
                    <label for="reason" class="block text-sm font-semibold mb-2" style="color: #000000;">Reason (Optional)</label>
                    <textarea id="reason" name="reason" rows="3" class="block w-full rounded-lg shadow-sm focus:ring-2 focus:ring-opacity-50 transition-all duration-200 p-3" style="border: 2px solid rgba(107, 201, 79, 0.3); color: #000000; background-color: #ffffff;" placeholder="Enter reason for deletion..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 border-t flex justify-end gap-3 bg-gray-50" style="border-color: #6bc94f;">
                <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:shadow-lg transform hover:-translate-y-0.5" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                    Request Deletion
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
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
    
    if (!confirm(`Are you sure you want to request deletion for ${checkboxes.length} product(s)? This will send a deletion request to admin for approval.`)) {
        return;
    }
    
    const productIds = Array.from(checkboxes).map(cb => cb.value).join(',');
    document.getElementById('productIds').value = productIds;
    document.getElementById('bulkDeleteForm').submit();
}

function toggleMobileFilters() {
    const filters = document.getElementById('mobileFilters');
    const icon = document.getElementById('filterToggleIcon');
    filters.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}

function openDeleteModal(productId, productName) {
    document.getElementById('productName').textContent = productName;
    document.getElementById('deleteForm').action = `/manager/products/${productId}`;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.querySelector('.animate-scale-in').style.animation = 'scaleIn 0.3s ease-out';
    }, 10);
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.querySelector('.animate-scale-in').style.animation = 'scaleOut 0.2s ease-out';
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 200);
}

// Close modal on outside click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endpush
@endsection
