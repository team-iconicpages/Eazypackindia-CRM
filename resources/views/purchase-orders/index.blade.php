@extends('layouts.dashboard')

@section('title', 'Purchase Orders')
@section('page-title', 'View All Purchase Orders')

@section('content')
<div class="space-y-6">
    @if(session('success'))
    <div class="rounded-lg shadow p-4" style="background-color: #efe; border: 1px solid #6bc94f;">
        <p style="color: #060;">{{ session('success') }}</p>
    </div>
    @endif

    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">All Purchase Orders</h3>
            <div class="flex flex-col sm:flex-row gap-3 flex-1 lg:flex-initial lg:justify-end">
                <!-- Desktop Search -->
                <form method="GET" action="{{ route('purchase-orders.index') }}" class="hidden lg:block">
                    <div class="flex items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by PO number, customer..." class="px-4 py-2 rounded-md text-sm focus:outline-none mobile-input" style="min-width: 250px; border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <button type="submit" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                        @if(request('search'))
                        <a href="{{ route('purchase-orders.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #6bc94f;">
                            Clear
                        </a>
                        @endif
                    </div>
                </form>
                <!-- Mobile Search -->
                <form method="GET" action="{{ route('purchase-orders.index') }}" class="lg:hidden w-full">
                    <div class="flex items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search PO..." class="flex-1 mobile-input px-4 py-2.5 rounded-xl text-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <button type="submit" class="px-4 py-2.5 rounded-xl text-sm font-medium hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                        @if(request('search'))
                        <a href="{{ route('purchase-orders.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #6bc94f;">
                            Clear
                        </a>
                        @endif
                    </div>
                </form>
                <a href="{{ route('purchase-orders.create') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80 whitespace-nowrap" style="background-color: #6bc94f; color: #ffffff;">Create New PO</a>
            </div>
        </div>

        @if($purchaseOrders->count() > 0)
        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full" style="border: 1px solid #6bc94f;">
                <thead>
                    <tr style="background-color: rgba(107, 201, 79, 0.1);">
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">PO Number</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Customer ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Customer</th>
                        @if(auth()->user()->role === 'manager')
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Created By</th>
                        @endif
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Expected Delivery</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Total Amount</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Items</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Created Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrders as $po)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $po->po_number }}</td>
                        <td class="px-4 py-3 text-sm font-semibold" style="color: #6bc94f; border-bottom: 1px solid #6bc94f;">{{ $po->customer->customer_code ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $po->customer->name }}</td>
                        @if(auth()->user()->role === 'manager')
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">
                            <span class="px-2 py-1 rounded text-xs" style="background-color: rgba(107, 201, 79, 0.2); color: #6bc94f;">
                                {{ $po->createdBy ? $po->createdBy->name : 'N/A' }}
                            </span>
                        </td>
                        @endif
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $po->expected_delivery_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm font-semibold" style="color: #000000; border-bottom: 1px solid #6bc94f;">₹{{ number_format($po->total_amount, 2) }}</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $po->items->count() }} items</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $po->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm" style="border-bottom: 1px solid #6bc94f;">
                            <a href="{{ route('purchase-orders.show', $po) }}" class="px-3 py-1 rounded text-sm hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden mobile-container px-4 py-3 space-y-3">
            @foreach($purchaseOrders as $index => $po)
            <div class="mobile-card animate-fade-in-up" style="animation-delay: {{ $index * 0.03 }}s;">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="mobile-title mb-1.5" style="color: #000000;">{{ $po->po_number }}</h4>
                        <p class="mobile-badge inline-block" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; font-size: 11px;">{{ $po->customer->customer_code ?? 'N/A' }}</p>
                    </div>
                </div>
                
                <div class="space-y-3 mb-4 pb-4 border-b" style="border-color: rgba(0, 0, 0, 0.06);">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                            <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="mobile-text font-semibold" style="color: #000000;">{{ $po->customer->name }}</p>
                            <p class="text-xs mt-0.5" style="color: #666;">{{ $po->customer->email ?? '' }}</p>
                        </div>
                    </div>
                    @if(auth()->user()->role === 'manager')
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                            <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="mobile-text" style="color: #000000;">Created by: {{ $po->createdBy ? $po->createdBy->name : 'N/A' }}</p>
                    </div>
                    @endif
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="mobile-subtitle mb-1">Expected Delivery</p>
                            <p class="mobile-text font-semibold" style="color: #000000;">{{ $po->expected_delivery_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="mobile-subtitle mb-1">Items</p>
                            <p class="mobile-text font-semibold" style="color: #000000;">{{ $po->items->count() }} items</p>
                        </div>
                    </div>
                    <div>
                        <p class="mobile-subtitle mb-1">Total Amount</p>
                        <p class="mobile-text font-bold" style="color: #6bc94f; font-size: 18px;">₹{{ number_format($po->total_amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="mobile-subtitle mb-1">Created Date</p>
                        <p class="mobile-text" style="color: #000000;">{{ $po->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                
                <div class="pt-3">
                    <a href="{{ route('purchase-orders.show', $po) }}" class="w-full mobile-btn text-center block" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; border: 1.5px solid rgba(107, 201, 79, 0.3);">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $purchaseOrders->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <div class="flex flex-col items-center gap-3">
                <svg class="w-16 h-16" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                @if(request('search'))
                    <p class="text-sm font-medium" style="color: #666;">No purchase orders found matching "{{ request('search') }}".</p>
                    <a href="{{ route('purchase-orders.index') }}" class="text-sm hover:opacity-80" style="color: #6bc94f;">Clear search</a>
                @else
                    <p class="text-sm font-medium" style="color: #666;">No purchase orders found.</p>
                    <a href="{{ route('purchase-orders.create') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">Create Your First PO</a>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

