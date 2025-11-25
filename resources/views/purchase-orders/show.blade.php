@extends('layouts.dashboard')

@section('title', 'Purchase Order Details')
@section('page-title', 'Purchase Order Details')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold font-amaranth" style="color: #000000;">PO Number: {{ $purchaseOrder->po_number }}</h3>
            <a href="{{ route('purchase-orders.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Back to List</a>
        </div>

        <!-- PO Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Customer ID</p>
                <p class="font-semibold" style="color: #6bc94f;">{{ $purchaseOrder->customer->customer_code ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Customer Name</p>
                <p style="color: #000000;">{{ $purchaseOrder->customer->name }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Customer Email</p>
                <p style="color: #000000;">{{ $purchaseOrder->customer->email }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Product Code</p>
                <p style="color: #000000;">{{ $purchaseOrder->sku_number ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Expected Delivery Date</p>
                <p style="color: #000000;">{{ $purchaseOrder->expected_delivery_date->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Created By</p>
                <p style="color: #000000;">{{ $purchaseOrder->createdBy->name }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold font-amaranth mb-1" style="color: #6bc94f;">Created Date</p>
                <p style="color: #000000;">{{ $purchaseOrder->created_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        <!-- Products Table -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Products</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full" style="border: 1px solid #6bc94f;">
                    <thead>
                        <tr style="background-color: rgba(107, 201, 79, 0.1);">
                            <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">#</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Product Name</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Product Code</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Quantity</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Unit Price</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchaseOrder->items as $index => $item)
                        <tr>
                            <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">
                                @if($item->product_id && auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.products.show', $item->product_id) }}" class="hover:underline" style="color: #6bc94f;">{{ $item->product_name }}</a>
                                @else
                                    {{ $item->product_name }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $item->product_sku ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold" style="color: #000000; border-bottom: 1px solid #6bc94f;">₹{{ number_format($item->total_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-right text-lg font-semibold font-amaranth" style="color: #000000; border-top: 2px solid #6bc94f;">Grand Total:</td>
                            <td class="px-4 py-3 text-left text-lg font-semibold font-amaranth" style="color: #6bc94f; border-top: 2px solid #6bc94f;">₹{{ number_format($purchaseOrder->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

