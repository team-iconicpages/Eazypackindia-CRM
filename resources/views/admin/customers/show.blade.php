@extends('layouts.dashboard')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Customer Information</h3>
        <div class="space-x-2">
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">
                Back to List
            </a>
        </div>
    </div>

    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #6bc94f;">Customer ID</label>
                <p class="text-base font-semibold" style="color: #6bc94f;">{{ $customer->customer_code ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Name</label>
                <p class="text-base" style="color: #000000;">{{ $customer->name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Email</label>
                <p class="text-base" style="color: #000000;">{{ $customer->email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Phone</label>
                <p class="text-base" style="color: #000000;">{{ $customer->phone }}</p>
            </div>

            @if($customer->company_name)
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Company Name</label>
                <p class="text-base" style="color: #000000;">{{ $customer->company_name }}</p>
            </div>
            @endif

            @if($customer->address)
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Address</label>
                <p class="text-base" style="color: #000000;">{{ $customer->address }}</p>
            </div>
            @endif

            @if($customer->city)
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">City</label>
                <p class="text-base" style="color: #000000;">{{ $customer->city }}</p>
            </div>
            @endif

            @if($customer->state)
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">State</label>
                <p class="text-base" style="color: #000000;">{{ $customer->state }}</p>
            </div>
            @endif

            @if($customer->pincode)
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Pincode</label>
                <p class="text-base" style="color: #000000;">{{ $customer->pincode }}</p>
            </div>
            @endif

            @if($customer->createdBy)
            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Created By</label>
                <p class="text-base" style="color: #000000;">{{ $customer->createdBy->name }} ({{ $customer->createdBy->email }})</p>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium mb-1" style="color: #000000;">Created Date</label>
                <p class="text-base" style="color: #000000;">{{ $customer->created_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

