@extends('layouts.dashboard')

@section('title', 'Employee Dashboard')
@section('page-title', 'Employee Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="rounded-lg shadow-lg p-8" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
        <h1 class="text-3xl font-bold mb-2 font-amaranth" style="color: #ffffff;">Welcome, {{ auth()->user()->name }}!</h1>
        <p style="color: rgba(255, 255, 255, 0.9);">You are logged in as an Employee. View your statistics and updates here.</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Total Customers Card -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium" style="color: #000000;">Total Customers</p>
                    <p class="text-3xl font-bold font-amaranth mt-2" style="color: #6bc94f;">{{ $totalCustomers }}</p>
                </div>
                <div class="p-4 rounded-full" style="background-color: rgba(107, 201, 79, 0.1);">
                    <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('customers.index') }}" class="mt-4 inline-block text-sm font-medium hover:opacity-80" style="color: #6bc94f;">View All Customers →</a>
        </div>
        
        <!-- Total PO Created Card -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium" style="color: #000000;">Total PO Created</p>
                    <p class="text-3xl font-bold font-amaranth mt-2" style="color: #6bc94f;">{{ $totalPOs }}</p>
                </div>
                <div class="p-4 rounded-full" style="background-color: rgba(107, 201, 79, 0.1);">
                    <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('purchase-orders.index') }}" class="mt-4 inline-block text-sm font-medium hover:opacity-80" style="color: #6bc94f;">View All PO →</a>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Recent Customers -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Recent Customers</h3>
                <a href="{{ route('customers.index') }}" class="text-sm font-medium hover:opacity-80" style="color: #6bc94f;">View All</a>
            </div>
            @if($recentCustomers->count() > 0)
            <div class="space-y-3">
                @foreach($recentCustomers as $customer)
                <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: rgba(107, 201, 79, 0.05);">
                    <div>
                        <p class="font-medium" style="color: #000000;">{{ $customer->name }}</p>
                        <p class="text-sm" style="color: #000000;">{{ $customer->email }}</p>
                    </div>
                    <span class="text-xs" style="color: #000000;">{{ $customer->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-center py-4" style="color: #000000;">No customers yet.</p>
            @endif
        </div>
        
        <!-- Recent Purchase Orders -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Recent Purchase Orders</h3>
                <a href="{{ route('purchase-orders.index') }}" class="text-sm font-medium hover:opacity-80" style="color: #6bc94f;">View All</a>
            </div>
            @if($recentPOs->count() > 0)
            <div class="space-y-3">
                @foreach($recentPOs as $po)
                <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: rgba(107, 201, 79, 0.05);">
                    <div>
                        <p class="font-medium" style="color: #000000;">{{ $po->po_number }}</p>
                        <p class="text-sm" style="color: #000000;">{{ $po->customer->name }} • ₹{{ number_format($po->total_amount, 2) }}</p>
                    </div>
                    <span class="text-xs" style="color: #000000;">{{ $po->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-center py-4" style="color: #000000;">No purchase orders yet.</p>
            @endif
        </div>
    </div>
    
    <!-- Instructions Card -->
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold font-amaranth mb-2" style="color: #000000;">Quick Actions</h3>
                <ul class="list-disc list-inside space-y-2" style="color: #000000;">
                    <li><a href="{{ route('customers.create') }}" class="hover:opacity-80" style="color: #6bc94f;">Add New Customer</a></li>
                    <li><a href="{{ route('purchase-orders.create') }}" class="hover:opacity-80" style="color: #6bc94f;">Create New Purchase Order</a></li>
                    <li>Contact your manager for any questions</li>
                    <li>Keep your profile information updated</li>
                </ul>
            </div>
        </div>
    </div>
    
</div>

<!-- Floating Action Button (FAB) for Create PO -->
<a href="{{ route('purchase-orders.create') }}" 
   class="fab-button fixed bottom-8 right-8 z-50 w-16 h-16 rounded-full shadow-2xl flex items-center justify-center text-white transition-all duration-300 animate-fade-in-up"
   style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);"
   title="Create Purchase Order">
    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
    </svg>
</a>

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
        animation: fadeInUp 0.6s ease-out;
    }
    
    /* Hover effect for FAB */
    .fab-button:hover {
        transform: scale(1.1) rotate(90deg);
        animation: pulse 2s infinite;
    }
    
    /* Pulse animation on hover */
    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(107, 201, 79, 0.7);
        }
        50% {
            box-shadow: 0 0 0 10px rgba(107, 201, 79, 0);
        }
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .fab-button {
            bottom: 1.5rem !important;
            right: 1.5rem !important;
            width: 3.5rem !important;
            height: 3.5rem !important;
        }
        
        .fab-button svg {
            width: 1.75rem !important;
            height: 1.75rem !important;
        }
    }
</style>
@endpush
@endsection
