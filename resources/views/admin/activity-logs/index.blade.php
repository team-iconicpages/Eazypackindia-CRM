@extends('layouts.dashboard')

@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@push('styles')
<style>
    .filter-btn {
        transition: all 0.2s;
    }
    .filter-btn.active {
        background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);
        color: #ffffff;
    }
    .log-item {
        transition: all 0.2s;
    }
    .log-item:hover {
        background-color: rgba(107, 201, 79, 0.05);
    }
    .loading-spinner {
        display: none;
    }
    .loading-spinner.active {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-lg p-6" style="border: 1px solid #6bc94f;">
        <div class="flex flex-col lg:flex-row gap-4">
            <!-- Date Filter -->
            <div class="flex-1">
                <label class="block text-sm font-semibold mb-2" style="color: #000000;">Time Period</label>
                <div class="flex flex-wrap gap-2">
                    <button onclick="applyFilter('all')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ $filter === 'all' ? 'active' : '' }}" style="border: 2px solid #6bc94f; {{ $filter === 'all' ? 'background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%); color: #ffffff;' : 'color: #6bc94f; background-color: #ffffff;' }}">
                        All Time
                    </button>
                    <button onclick="applyFilter('daily')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ $filter === 'daily' ? 'active' : '' }}" style="border: 2px solid #6bc94f; {{ $filter === 'daily' ? 'background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%); color: #ffffff;' : 'color: #6bc94f; background-color: #ffffff;' }}">
                        Today
                    </button>
                    <button onclick="applyFilter('weekly')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ $filter === 'weekly' ? 'active' : '' }}" style="border: 2px solid #6bc94f; {{ $filter === 'weekly' ? 'background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%); color: #ffffff;' : 'color: #6bc94f; background-color: #ffffff;' }}">
                        This Week
                    </button>
                    <button onclick="applyFilter('monthly')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ $filter === 'monthly' ? 'active' : '' }}" style="border: 2px solid #6bc94f; {{ $filter === 'monthly' ? 'background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%); color: #ffffff;' : 'color: #6bc94f; background-color: #ffffff;' }}">
                        This Month
                    </button>
                    <button onclick="applyFilter('yearly')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium {{ $filter === 'yearly' ? 'active' : '' }}" style="border: 2px solid #6bc94f; {{ $filter === 'yearly' ? 'background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%); color: #ffffff;' : 'color: #6bc94f; background-color: #ffffff;' }}">
                        This Year
                    </button>
                </div>
            </div>

            <!-- Role Filter -->
            <div class="flex-1">
                <label class="block text-sm font-semibold mb-2" style="color: #000000;">User Role</label>
                <select id="roleFilter" onchange="applyFilters()" class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                    <option value="">All Roles</option>
                    <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="employee" {{ request('role') === 'employee' ? 'selected' : '' }}>Employee</option>
                </select>
            </div>

            <!-- Action Filter -->
            <div class="flex-1">
                <label class="block text-sm font-semibold mb-2" style="color: #000000;">Action Type</label>
                <select id="actionFilter" onchange="applyFilters()" class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
                    <option value="">All Actions</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $action)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search -->
            <div class="flex-1">
                <label class="block text-sm font-semibold mb-2" style="color: #000000;">Search</label>
                <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Search logs..." onkeyup="debounceSearch()" class="w-full px-4 py-2 rounded-lg border focus:ring-2 focus:ring-opacity-50 transition-all" style="border-color: rgba(107, 201, 79, 0.3);">
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="loading-spinner text-center py-8">
        <svg class="animate-spin h-12 w-12 mx-auto" style="color: #6bc94f;" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="mt-4 text-sm" style="color: #666;">Loading logs...</p>
    </div>

    <!-- Logs Table -->
    <div id="logsContainer" class="bg-white rounded-lg shadow-lg overflow-hidden" style="border: 1px solid #6bc94f;">
        <div id="logsTableContainer">
            @include('admin.activity-logs.partials.logs-table', ['logs' => $logs])
        </div>
        <div id="paginationContainer">
            @include('admin.activity-logs.partials.pagination', ['logs' => $logs])
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = '{{ $filter }}';
let searchTimeout;

function applyFilter(filter) {
    currentFilter = filter;
    // Update button states
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
        btn.style.background = '#ffffff';
        btn.style.color = '#6bc94f';
    });
    event.target.classList.add('active');
    event.target.style.background = 'linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%)';
    event.target.style.color = '#ffffff';
    
    applyFilters();
}

function applyFilters() {
    const role = document.getElementById('roleFilter').value;
    const action = document.getElementById('actionFilter').value;
    const search = document.getElementById('searchInput').value;
    
    loadLogs(currentFilter, role, action, search);
}

function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
}

function loadLogs(filter = 'all', role = '', action = '', search = '', page = 1) {
    const loadingSpinner = document.getElementById('loadingSpinner');
    const logsContainer = document.getElementById('logsTableContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    
    loadingSpinner.classList.add('active');
    logsContainer.style.opacity = '0.5';
    
    const url = new URL('{{ route("admin.activity-logs.index") }}', window.location.origin);
    url.searchParams.set('filter', filter);
    if (role) url.searchParams.set('role', role);
    if (action) url.searchParams.set('action', action);
    if (search) url.searchParams.set('search', search);
    if (page > 1) url.searchParams.set('page', page);
    
    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        logsContainer.innerHTML = data.html;
        paginationContainer.innerHTML = data.pagination;
        loadingSpinner.classList.remove('active');
        logsContainer.style.opacity = '1';
        
        // Re-attach pagination click handlers
        attachPaginationHandlers();
    })
    .catch(error => {
        console.error('Error loading logs:', error);
        loadingSpinner.classList.remove('active');
        logsContainer.style.opacity = '1';
    });
}

function attachPaginationHandlers() {
    document.querySelectorAll('.pagination-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const page = this.getAttribute('data-page');
            const role = document.getElementById('roleFilter').value;
            const action = document.getElementById('actionFilter').value;
            const search = document.getElementById('searchInput').value;
            loadLogs(currentFilter, role, action, search, page);
        });
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    attachPaginationHandlers();
});
</script>
@endpush

