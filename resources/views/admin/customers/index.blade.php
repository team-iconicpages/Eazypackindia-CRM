@extends('layouts.dashboard')

@section('title', 'Customers Management')
@section('page-title', 'Customers Management')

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
</style>
@endpush

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold font-amaranth" style="color: #000000;">All Customers</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage and view all customers in the system</p>
        </div>
    </div>

    <!-- Filters Section -->
    <form method="GET" action="{{ route('admin.customers.index') }}" id="filterForm">
        <!-- Desktop Filters -->
        <div class="hidden lg:block rounded-lg shadow p-6 mb-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone, code..." class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">City</label>
                    <select name="city" class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">State</label>
                    <select name="state" class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <option value="">All States</option>
                        @foreach($states as $state)
                            <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">Created By</label>
                    <select name="created_by" class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <option value="">All Employees</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('created_by') == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 mt-4">
                <a href="{{ route('admin.customers.index') }}" class="px-6 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                    Clear Filters
                </a>
                <button type="submit" class="px-6 py-2 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:shadow-md" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                    Apply Filters
                </button>
            </div>
        </div>

        <!-- Mobile Filter Button -->
        <div class="lg:hidden mb-4">
            <button type="button" onclick="toggleMobileFilters()" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-200 hover:shadow-md" style="border: 1px solid #6bc94f; background-color: #ffffff; color: #000000;">
                <span>Filters</span>
                <svg id="filterToggleIcon" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div id="mobileFilters" class="hidden mt-2 p-4 rounded-lg space-y-3 animate-fade-in-up" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">City</label>
                    <select name="city" class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">State</label>
                    <select name="state" class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <option value="">All States</option>
                        @foreach($states as $state)
                            <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: #000000;">Created By</label>
                    <select name="created_by" class="w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;">
                        <option value="">All Employees</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('created_by') == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 pt-2">
                    <a href="{{ route('admin.customers.index') }}" class="flex-1 px-4 py-2 rounded-md text-sm font-medium text-center transition-all duration-200 hover:shadow-md" style="border: 1px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                        Clear
                    </a>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-md text-sm font-medium text-white transition-all duration-200 hover:shadow-md" style="background-color: #6bc94f;">
                        Apply
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Desktop Table View -->
    <div class="hidden lg:block rounded-lg shadow overflow-hidden" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Customer ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Phone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Company</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">City</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Created By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($customers as $customer)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold" style="color: #6bc94f;">{{ $customer->customer_code ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">{{ $customer->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $customer->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $customer->phone }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $customer->company_name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $customer->city ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                            @if($customer->createdBy)
                                {{ $customer->createdBy->name }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="hover:opacity-80" style="color: #6bc94f;">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-sm" style="color: #000000;">No customers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t" style="border-color: #6bc94f;">
            {{ $customers->links() }}
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="lg:hidden mobile-container px-4 py-3 space-y-3">
        @forelse($customers as $index => $customer)
        <div class="mobile-card animate-fade-in-up" style="animation-delay: {{ $index * 0.03 }}s;">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <h4 class="mobile-title mb-1.5" style="color: #000000;">{{ $customer->name }}</h4>
                    <p class="mobile-badge inline-block" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; font-size: 11px;">{{ $customer->customer_code ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="space-y-3 mb-4 pb-4 border-b" style="border-color: rgba(0, 0, 0, 0.06);">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                        <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="mobile-text flex-1 truncate" style="color: #000000;">{{ $customer->email }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                        <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <p class="mobile-text flex-1" style="color: #000000;">{{ $customer->phone }}</p>
                </div>
                @if($customer->company_name)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                        <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <p class="mobile-text flex-1" style="color: #000000;">{{ $customer->company_name }}</p>
                </div>
                @endif
                @if($customer->city || $customer->state)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                        <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <p class="mobile-text flex-1" style="color: #000000;">{{ $customer->city ?? '' }}{{ $customer->city && $customer->state ? ', ' : '' }}{{ $customer->state ?? '' }}</p>
                </div>
                @endif
                @if($customer->createdBy)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: rgba(107, 201, 79, 0.1);">
                        <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <p class="text-xs" style="color: #666;">Created by: {{ $customer->createdBy->name }}</p>
                </div>
                @endif
            </div>
            
            <div class="pt-3">
                <a href="{{ route('admin.customers.show', $customer) }}" class="w-full mobile-btn text-center block" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f; border: 1.5px solid rgba(107, 201, 79, 0.3);">
                    View Details
                </a>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="flex flex-col items-center gap-3">
                <svg class="w-16 h-16" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <p class="text-sm font-medium" style="color: #666;">No customers found.</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination for Mobile -->
    @if($customers->hasPages())
    <div class="lg:hidden">
        <div class="px-4 py-3 border-t" style="border-color: #6bc94f;">
            {{ $customers->links() }}
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function toggleMobileFilters() {
    const filters = document.getElementById('mobileFilters');
    const icon = document.getElementById('filterToggleIcon');
    filters.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}
</script>
@endpush
@endsection

