@extends('layouts.dashboard')

@section('title', 'Product Deletion Requests')
@section('page-title', 'Product Deletion Requests')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Product Deletion Requests</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage product deletion requests from managers</p>
        </div>
    </div>

    <!-- Pending Requests -->
    @if($pendingRequests->count() > 0)
    <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Pending Requests</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Requested By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Reason</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($pendingRequests as $request)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                            {{ $request->product->name }}<br>
                            <span class="text-xs" style="color: #666;">SKU: {{ $request->product->sku }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->requestedBy->name }}</td>
                        <td class="px-6 py-4 text-sm" style="color: #000000;">{{ $request->reason ?? 'No reason provided' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <form action="{{ route('admin.product-deletions.approve', $request->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure you want to approve this deletion? The product will be permanently deleted.')" class="px-3 py-1 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                                    Approve
                                </button>
                            </form>
                            <button onclick="openRejectModal({{ $request->id }})" class="px-3 py-1 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #ef4444;">
                                Reject
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- All Requests -->
    <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">All Requests</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Requested By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Reason</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Reviewed By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($allRequests as $request)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                            @if($request->product)
                                {{ $request->product->name }}<br>
                                <span class="text-xs" style="color: #666;">SKU: {{ $request->product->sku }}</span>
                            @else
                                <span style="color: #999;">Product Deleted</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->requestedBy->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($request->status === 'pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #f59e0b; color: #ffffff;">Pending</span>
                            @elseif($request->status === 'approved')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #6bc94f; color: #ffffff;">Approved</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #ef4444; color: #ffffff;">Rejected</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm" style="color: #000000;">{{ $request->reason ?? 'No reason provided' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->reviewedBy ? $request->reviewedBy->name : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm" style="color: #000000;">No deletion requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t" style="border-color: #6bc94f;">
            {{ $allRequests->links() }}
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Reject Deletion Request</h3>
        </div>
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="p-6">
                <div class="mb-4">
                    <label for="admin_notes" class="block text-sm font-medium mb-2" style="color: #000000;">Rejection Reason (Optional)</label>
                    <textarea id="admin_notes" name="admin_notes" rows="3" class="block w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" placeholder="Enter reason for rejection..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 border-t flex justify-end space-x-2" style="border-color: #6bc94f;">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #ef4444;">Reject Request</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openRejectModal(requestId) {
    document.getElementById('rejectForm').action = `/admin/product-deletions/${requestId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectForm').reset();
}

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endpush
@endsection

