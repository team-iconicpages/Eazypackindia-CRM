@if($logs->hasPages())
<div class="px-4 py-4 border-t flex items-center justify-between" style="border-color: #6bc94f;">
    <div class="text-sm" style="color: #666;">
        Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} results
    </div>
    <div class="flex items-center gap-2">
        @if($logs->onFirstPage())
            <span class="px-3 py-2 rounded text-sm opacity-50 cursor-not-allowed" style="border: 1px solid #6bc94f; color: #6bc94f;">Previous</span>
        @else
            <a href="#" class="pagination-link px-3 py-2 rounded text-sm hover:opacity-80 transition-all" data-page="{{ $logs->currentPage() - 1 }}" style="border: 1px solid #6bc94f; color: #6bc94f;">Previous</a>
        @endif

        @foreach($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
            @if($page == $logs->currentPage())
                <span class="px-3 py-2 rounded text-sm font-semibold text-white" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">{{ $page }}</span>
            @else
                <a href="#" class="pagination-link px-3 py-2 rounded text-sm hover:opacity-80 transition-all" data-page="{{ $page }}" style="border: 1px solid #6bc94f; color: #6bc94f;">{{ $page }}</a>
            @endif
        @endforeach

        @if($logs->hasMorePages())
            <a href="#" class="pagination-link px-3 py-2 rounded text-sm hover:opacity-80 transition-all" data-page="{{ $logs->currentPage() + 1 }}" style="border: 1px solid #6bc94f; color: #6bc94f;">Next</a>
        @else
            <span class="px-3 py-2 rounded text-sm opacity-50 cursor-not-allowed" style="border: 1px solid #6bc94f; color: #6bc94f;">Next</span>
        @endif
    </div>
</div>
@endif

