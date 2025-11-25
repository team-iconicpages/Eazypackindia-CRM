@extends('layouts.dashboard')

@section('title', 'Manager Dashboard')
@section('page-title', 'Manager Dashboard')

@push('styles')
<style>
    .tab-button {
        transition: all 0.3s;
        border-bottom: 2px solid transparent;
    }
    .tab-button.active {
        border-bottom-color: #6bc94f;
        color: #6bc94f;
        font-weight: 600;
    }
    .tab-button:not(.active) {
        color: #666;
    }
    .tab-button:hover:not(.active) {
        color: #6bc94f;
    }
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="rounded-lg shadow-lg p-8" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
        <h1 class="text-3xl font-bold mb-2 font-amaranth" style="color: #ffffff;">Welcome, {{ auth()->user()->name }}!</h1>
    </div>
    
    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow" style="border: 1px solid #6bc94f;">
        <div class="border-b" style="border-color: #6bc94f;">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button onclick="switchTab('analytics')" id="tab-analytics" class="tab-button active py-4 px-1 font-medium text-sm">
                    Analytics & Charts
                </button>
                <button onclick="switchTab('employees')" id="tab-employees" class="tab-button py-4 px-1 font-medium text-sm">
                    Assigned Employees
                </button>
            </nav>
        </div>
        
        <!-- Analytics Tab Content -->
        <div id="content-analytics" class="tab-content active p-6">
            @if(count($employeeStats) > 0)
            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Pie Chart -->
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Employee Performance Distribution</h3>
                    <div style="height: 300px;">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
                
                <!-- Bar Graph -->
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Monthly Performance Trend</h3>
                    <div style="height: 300px;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Performance Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <p class="text-sm font-medium mb-2" style="color: #000000;">Top Performer</p>
                    <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">
                        {{ $performanceStats['top_performer'] ? $performanceStats['top_performer']['employee']->name : 'N/A' }}
                    </p>
                </div>
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <p class="text-sm font-medium mb-2" style="color: #000000;">Avg. Customers/Employee</p>
                    <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">{{ $performanceStats['average_customers'] }}</p>
                </div>
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <p class="text-sm font-medium mb-2" style="color: #000000;">Avg. POs/Employee</p>
                    <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">{{ $performanceStats['average_pos'] }}</p>
                </div>
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <p class="text-sm font-medium mb-2" style="color: #000000;">Total Revenue</p>
                    <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">₹{{ number_format($performanceStats['total_revenue'], 2) }}</p>
                </div>
            </div>
            @else
            <div class="text-center py-12">
                <p class="text-gray-500">No employees assigned yet. Contact admin for employee assignment.</p>
            </div>
            @endif
        </div>
        
        <!-- Employees Tab Content -->
        <div id="content-employees" class="tab-content p-6">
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
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($employeeStats as $stat)
                        <tr class="hover:opacity-80" style="background-color: #ffffff;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">{{ $stat['employee']->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $stat['employee']->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                                <span class="px-3 py-1 rounded-full text-sm font-medium" style="background-color: #6bc94f; color: #ffffff;">
                                    {{ $stat['customers_count'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                                <span class="px-3 py-1 rounded-full text-sm font-medium" style="background-color: #6bc94f; color: #ffffff;">
                                    {{ $stat['purchase_orders_count'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold" style="color: #6bc94f;">
                                ₹{{ number_format($stat['revenue'], 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <button onclick="openEmployeeDetails({{ $stat['employee']->id }})" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                                    View Details
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm" style="color: #000000;">
                                No employees assigned to you yet. Contact admin for employee assignment.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="lg:hidden space-y-4">
                @forelse($employeeStats as $stat)
                <div class="rounded-lg p-4 border transition-all hover:shadow-md" style="background-color: #ffffff; border-color: rgba(107, 201, 79, 0.3);">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1">
                            <h4 class="text-base font-bold mb-1" style="color: #000000;">{{ $stat['employee']->name }}</h4>
                            <p class="text-xs" style="color: #666;">{{ $stat['employee']->email }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 mb-3">
                        <div class="text-center p-2 rounded" style="background-color: rgba(107, 201, 79, 0.1);">
                            <p class="text-xs mb-1" style="color: #666;">Customers</p>
                            <p class="text-sm font-bold" style="color: #6bc94f;">{{ $stat['customers_count'] }}</p>
                        </div>
                        <div class="text-center p-2 rounded" style="background-color: rgba(107, 201, 79, 0.1);">
                            <p class="text-xs mb-1" style="color: #666;">POs</p>
                            <p class="text-sm font-bold" style="color: #6bc94f;">{{ $stat['purchase_orders_count'] }}</p>
                        </div>
                        <div class="text-center p-2 rounded" style="background-color: rgba(107, 201, 79, 0.1);">
                            <p class="text-xs mb-1" style="color: #666;">Revenue</p>
                            <p class="text-sm font-bold" style="color: #6bc94f;">₹{{ number_format($stat['revenue'], 2) }}</p>
                        </div>
                    </div>
                    <button onclick="openEmployeeDetails({{ $stat['employee']->id }})" class="w-full px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                        View Details
                    </button>
                </div>
                @empty
                <div class="text-center py-8">
                    <p class="text-sm" style="color: #666;">No employees assigned to you yet. Contact admin for employee assignment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Employee Details Modal -->
<div id="employeeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b flex items-center justify-between sticky top-0 bg-white" style="border-color: #6bc94f;">
            <h3 class="text-xl font-semibold font-amaranth" style="color: #000000;">Employee Performance Details</h3>
            <button onclick="closeEmployeeDetails()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="employeeModalContent" class="p-6">
            <div class="text-center py-8">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 mx-auto" style="border-color: #6bc94f;"></div>
                <p class="mt-4 text-gray-500">Loading...</p>
            </div>
        </div>
    </div>
    
    <!-- Product Deletion Requests -->
    @if(isset($deletionRequests) && $deletionRequests->count() > 0)
    <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">My Product Deletion Requests</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Reason</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Requested Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Admin Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($deletionRequests as $request)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                            @if($request->product)
                                {{ $request->product->name }}<br>
                                <span class="text-xs" style="color: #666;">SKU: {{ $request->product->sku }}</span>
                            @else
                                <span style="color: #999;">Product Deleted</span>
                            @endif
                        </td>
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $request->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-sm" style="color: #000000;">{{ $request->admin_notes ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Tab Switching
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab
        document.getElementById('content-' + tabName).classList.add('active');
        document.getElementById('tab-' + tabName).classList.add('active');
        
        // Reinitialize charts if switching to analytics tab
        if (tabName === 'analytics') {
            setTimeout(() => {
                initCharts();
            }, 100);
        }
    }
    
    // Initialize Charts
    let pieChartInstance = null;
    let barChartInstance = null;
    
    function initCharts() {
        // Destroy existing charts
        if (pieChartInstance) pieChartInstance.destroy();
        if (barChartInstance) barChartInstance.destroy();
        
        // Pie Chart
        const pieCtx = document.getElementById('pieChart');
        if (pieCtx) {
            const pieData = @json($pieChartData);
            if (pieData.length > 0) {
                pieChartInstance = new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: pieData.map(item => item.label),
                        datasets: [{
                            data: pieData.map(item => item.value),
                            backgroundColor: [
                                '#6bc94f',
                                '#5ab83d',
                                '#4a9d2e',
                                '#3d821f',
                                '#2f6710',
                                '#1f4a08',
                            ],
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }
        }
        
        // Bar Chart
        const barCtx = document.getElementById('barChart');
        if (barCtx) {
            const barData = @json($barChartData);
            if (barData.months && barData.months.length > 0) {
                barChartInstance = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: barData.months,
                        datasets: [
                            {
                                label: 'Customers',
                                data: barData.data.map(d => d.customers),
                                backgroundColor: '#6bc94f',
                            },
                            {
                                label: 'Purchase Orders',
                                data: barData.data.map(d => d.purchase_orders),
                                backgroundColor: '#5ab83d',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }
        }
    }
    
    // Employee Details Modal
    function openEmployeeDetails(employeeId) {
        const modal = document.getElementById('employeeModal');
        const content = document.getElementById('employeeModalContent');
        modal.classList.remove('hidden');
        
        content.innerHTML = `
            <div class="text-center py-8">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 mx-auto" style="border-color: #6bc94f;"></div>
                <p class="mt-4 text-gray-500">Loading...</p>
            </div>
        `;
        
        fetch(`{{ url('/manager/employee') }}/${employeeId}/details`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            renderEmployeeDetails(data);
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = '<p class="text-red-500 text-center py-8">Error loading employee details.</p>';
        });
    }
    
    function renderEmployeeDetails(data) {
        const content = document.getElementById('employeeModalContent');
        const monthlyData = data.monthly_data;
        
        content.innerHTML = `
            <div class="space-y-6">
                <div>
                    <h4 class="text-lg font-semibold font-amaranth mb-2" style="color: #000000;">${data.employee.name}</h4>
                    <p class="text-sm text-gray-600">${data.employee.email}</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-lg shadow p-4" style="background-color: #f9fafb; border: 1px solid #6bc94f;">
                        <p class="text-sm font-medium mb-1" style="color: #000000;">Total Customers</p>
                        <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">${data.total_customers}</p>
                    </div>
                    <div class="rounded-lg shadow p-4" style="background-color: #f9fafb; border: 1px solid #6bc94f;">
                        <p class="text-sm font-medium mb-1" style="color: #000000;">Total Purchase Orders</p>
                        <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">${data.total_purchase_orders}</p>
                    </div>
                    <div class="rounded-lg shadow p-4" style="background-color: #f9fafb; border: 1px solid #6bc94f;">
                        <p class="text-sm font-medium mb-1" style="color: #000000;">Total Revenue</p>
                        <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">₹${parseFloat(data.total_revenue).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                    </div>
                </div>
                
                <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                    <h4 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Monthly Performance</h4>
                    <div style="height: 300px;">
                        <canvas id="employeeBarChart"></canvas>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="rounded-lg shadow p-4" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                        <h4 class="font-semibold mb-3" style="color: #000000;">Recent Customers</h4>
                        <div class="space-y-2">
                            ${data.recent_customers.length > 0 ? 
                                data.recent_customers.map(c => `<div class="text-sm py-1 border-b" style="border-color: #e5e7eb;"><strong>${c.name}</strong><br><span class="text-xs text-gray-500">${c.email}</span><br><span class="text-xs text-gray-400">${c.created_at}</span></div>`).join('') 
                                : '<p class="text-gray-500 text-sm">No customers yet</p>'
                            }
                        </div>
                    </div>
                    <div class="rounded-lg shadow p-4" style="background-color: #ffffff; border: 1px solid #6bc94f;">
                        <h4 class="font-semibold mb-3" style="color: #000000;">Recent Purchase Orders</h4>
                        <div class="space-y-2">
                            ${data.recent_purchase_orders.length > 0 ? 
                                data.recent_purchase_orders.map(po => `<div class="text-sm py-1 border-b" style="border-color: #e5e7eb;"><strong>${po.po_number}</strong><br><span class="text-xs text-gray-500">${po.customer_name}</span><br><span class="text-xs font-semibold" style="color: #6bc94f;">₹${parseFloat(po.total_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span> - <span class="text-xs text-gray-400">${po.created_at}</span></div>`).join('') 
                                : '<p class="text-gray-500 text-sm">No purchase orders yet</p>'
                            }
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Initialize employee bar chart
        setTimeout(() => {
            const ctx = document.getElementById('employeeBarChart');
            if (ctx && monthlyData && monthlyData.length > 0) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: monthlyData.map(d => d.month),
                        datasets: [
                            {
                                label: 'Customers',
                                data: monthlyData.map(d => d.customers),
                                backgroundColor: '#6bc94f',
                            },
                            {
                                label: 'Purchase Orders',
                                data: monthlyData.map(d => d.purchase_orders),
                                backgroundColor: '#5ab83d',
                            },
                            {
                                label: 'Revenue (₹)',
                                data: monthlyData.map(d => parseFloat(d.revenue)),
                                backgroundColor: '#4a9d2e',
                                yAxisID: 'y1',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                position: 'left',
                            },
                            y1: {
                                type: 'linear',
                                position: 'right',
                                beginAtZero: true,
                                grid: {
                                    drawOnChartArea: false,
                                },
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }
        }, 100);
    }
    
    function closeEmployeeDetails() {
        document.getElementById('employeeModal').classList.add('hidden');
    }
    
    // Initialize charts on page load
    document.addEventListener('DOMContentLoaded', function() {
        initCharts();
    });
    
    // Close modal on outside click
    document.getElementById('employeeModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEmployeeDetails();
        }
    });
</script>
@endpush
@endsection
