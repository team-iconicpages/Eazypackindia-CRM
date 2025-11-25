@extends('layouts.dashboard')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="space-y-6">
    @if(auth()->user()->role === 'manager')
        <!-- Manager View: Assigned Employees Analytics -->
        @if(isset($assignedEmployees) && $assignedEmployees->count() > 0)
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Assigned Employees</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $assignedEmployees->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Total Customers</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $totalCustomers }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Purchase Orders</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $totalPurchaseOrders }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Total Revenue</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">₹{{ number_format($totalRevenue, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Employee Analytics Table -->
        <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
                <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Assigned Employees Analytics</h3>
            </div>
            
            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y">
                    <thead style="background-color: rgba(107, 201, 79, 0.1);">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Employee Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Customers Added</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Purchase Orders</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($employeeAnalytics as $analytics)
                        <tr class="hover:opacity-80" style="background-color: #ffffff;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">{{ $analytics['employee']->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $analytics['employee']->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $analytics['customers_count'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $analytics['purchase_orders_count'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold" style="color: #6bc94f;">₹{{ number_format($analytics['revenue'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="lg:hidden p-4 space-y-4">
                @foreach($employeeAnalytics as $analytics)
                <div class="rounded-lg p-4 border transition-all hover:shadow-md" style="background-color: #ffffff; border-color: rgba(107, 201, 79, 0.3);">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1">
                            <h4 class="text-base font-bold mb-1" style="color: #000000;">{{ $analytics['employee']->name }}</h4>
                            <p class="text-xs" style="color: #666;">{{ $analytics['employee']->email }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 pt-3 border-t" style="border-color: rgba(107, 201, 79, 0.2);">
                        <div>
                            <p class="text-xs mb-1" style="color: #666;">Customers</p>
                            <p class="text-sm font-bold" style="color: #000000;">{{ $analytics['customers_count'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs mb-1" style="color: #666;">POs</p>
                            <p class="text-sm font-bold" style="color: #000000;">{{ $analytics['purchase_orders_count'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs mb-1" style="color: #666;">Revenue</p>
                            <p class="text-sm font-bold" style="color: #6bc94f;">₹{{ number_format($analytics['revenue'], 2) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="rounded-lg shadow p-12 text-center" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <p class="text-gray-500">No employees assigned yet. Contact admin for employee assignment.</p>
        </div>
        @endif
    @else
        <!-- Admin View: All Users -->
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Total Users</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $totalUsers }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Admins</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $totalAdmins }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Managers</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $totalManagers }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg p-3" style="background-color: #6bc94f;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: #000000;">Employees</p>
                        <p class="text-2xl font-semibold font-amaranth" style="color: #6bc94f;">{{ $totalEmployees }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Users Table -->
        <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
                <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Recent Users</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y">
                    <thead style="background-color: rgba(107, 201, 79, 0.1);">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($recentUsers as $user)
                        <tr class="hover:opacity-80" style="background-color: #ffffff;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #6bc94f; color: #ffffff;">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $user->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm" style="color: #000000;">No users found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

