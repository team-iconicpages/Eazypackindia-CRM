@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@push('styles')
<style>
    .stat-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="rounded-lg shadow-lg p-8" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
        <h1 class="text-3xl font-bold mb-2 font-amaranth" style="color: #ffffff;">Welcome, {{ auth()->user()->name }}!</h1>
        <p style="color: rgba(255, 255, 255, 0.9);">Complete overview of your organization's performance</p>
    </div>
    
    <!-- Key Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium mb-1" style="color: #666;">Total Users</p>
                    <p class="text-3xl font-bold font-amaranth" style="color: #6bc94f;">{{ $totalUsers }}</p>
                </div>
                <div class="rounded-full p-3" style="background-color: rgba(107, 201, 79, 0.1);">
                    <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="stat-card rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium mb-1" style="color: #666;">Managers</p>
                    <p class="text-3xl font-bold font-amaranth" style="color: #6bc94f;">{{ $totalManagers }}</p>
                </div>
                <div class="rounded-full p-3" style="background-color: rgba(107, 201, 79, 0.1);">
                    <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="stat-card rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium mb-1" style="color: #666;">Employees</p>
                    <p class="text-3xl font-bold font-amaranth" style="color: #6bc94f;">{{ $totalEmployees }}</p>
                </div>
                <div class="rounded-full p-3" style="background-color: rgba(107, 201, 79, 0.1);">
                    <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="stat-card rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium mb-1" style="color: #666;">Total Revenue</p>
                    <p class="text-3xl font-bold font-amaranth" style="color: #6bc94f;">₹{{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="rounded-full p-3" style="background-color: rgba(107, 201, 79, 0.1);">
                    <svg class="w-8 h-8" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row 1: Monthly Trends & Role Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Performance Trend -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Monthly Performance Trend</h3>
            <div style="height: 300px;">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>
        
        <!-- Role Distribution -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">User Role Distribution</h3>
            <div style="height: 300px;">
                <canvas id="roleDistributionChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Charts Row 2: Manager Performance & Employee Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Manager Performance -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Manager Performance Overview</h3>
            <div style="height: 300px;">
                <canvas id="managerPerformanceChart"></canvas>
            </div>
        </div>
        
        <!-- Manager-Employee Distribution -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Employees per Manager</h3>
            <div style="height: 300px;">
                <canvas id="managerEmployeeChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Charts Row 3: Top Performers & Performance Comparison -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Employees -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Top 10 Employees</h3>
            <div style="height: 350px;">
                <canvas id="topEmployeesChart"></canvas>
            </div>
        </div>
        
        <!-- Performance Comparison -->
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Manager vs Employee Performance</h3>
            <div style="height: 350px;">
                <canvas id="performanceComparisonChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <p class="text-sm font-medium mb-2" style="color: #666;">Total Customers</p>
            <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">{{ $totalCustomers }}</p>
        </div>
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <p class="text-sm font-medium mb-2" style="color: #666;">Total Purchase Orders</p>
            <p class="text-2xl font-bold font-amaranth" style="color: #6bc94f;">{{ $totalPurchaseOrders }}</p>
        </div>
        <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
            <div class="flex items-center justify-between mb-2">
                <a href="{{ route('admin.manager-employees.index') }}" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                    Manage Assignments
                </a>
            </div>
        </div>
    </div>
    
    <!-- Product Deletion Requests -->
    @if($pendingDeletionRequests->count() > 0)
    <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="px-6 py-4 border-b flex justify-between items-center" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Pending Product Deletion Requests</h3>
            <a href="{{ route('admin.product-deletions.index') }}" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                View All
            </a>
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
                    @foreach($pendingDeletionRequests as $request)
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
                                <button type="submit" onclick="return confirm('Are you sure you want to approve this deletion?')" class="px-3 py-1 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Chart colors
    const primaryColor = '#6bc94f';
    const secondaryColor = '#5ab83d';
    const tertiaryColor = '#4a9d2e';
    const colors = ['#6bc94f', '#5ab83d', '#4a9d2e', '#3d821f', '#2f6710', '#1f4a08'];
    
    // Monthly Trend Chart
    const monthlyTrendCtx = document.getElementById('monthlyTrendChart');
    if (monthlyTrendCtx) {
        const monthlyData = @json($monthlyTrends);
        new Chart(monthlyTrendCtx, {
            type: 'line',
            data: {
                labels: monthlyData.months,
                datasets: [
                    {
                        label: 'Customers',
                        data: monthlyData.customers,
                        borderColor: primaryColor,
                        backgroundColor: primaryColor + '20',
                        tension: 0.4,
                        fill: true,
                    },
                    {
                        label: 'Purchase Orders',
                        data: monthlyData.purchase_orders,
                        borderColor: secondaryColor,
                        backgroundColor: secondaryColor + '20',
                        tension: 0.4,
                        fill: true,
                    },
                    {
                        label: 'Revenue (₹)',
                        data: monthlyData.revenue,
                        borderColor: tertiaryColor,
                        backgroundColor: tertiaryColor + '20',
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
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
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    }
    
    // Role Distribution Chart
    const roleDistCtx = document.getElementById('roleDistributionChart');
    if (roleDistCtx) {
        const roleData = @json($roleDistribution);
        new Chart(roleDistCtx, {
            type: 'doughnut',
            data: {
                labels: roleData.map(item => item.label),
                datasets: [{
                    data: roleData.map(item => item.value),
                    backgroundColor: colors.slice(0, roleData.length),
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
    
    // Manager Performance Chart
    const managerPerfCtx = document.getElementById('managerPerformanceChart');
    if (managerPerfCtx) {
        const managerData = @json($managerPerformanceData);
        new Chart(managerPerfCtx, {
            type: 'bar',
            data: {
                labels: managerData.map(m => m.name),
                datasets: [
                    {
                        label: 'Customers',
                        data: managerData.map(m => m.customers),
                        backgroundColor: primaryColor,
                    },
                    {
                        label: 'Purchase Orders',
                        data: managerData.map(m => m.purchase_orders),
                        backgroundColor: secondaryColor,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Manager-Employee Distribution Chart
    const managerEmpCtx = document.getElementById('managerEmployeeChart');
    if (managerEmpCtx) {
        const managerEmpData = @json($managerEmployeeDistribution);
        new Chart(managerEmpCtx, {
            type: 'pie',
            data: {
                labels: managerEmpData.map(item => item.label),
                datasets: [{
                    data: managerEmpData.map(item => item.value),
                    backgroundColor: colors,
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
    
    // Top Employees Chart
    const topEmpCtx = document.getElementById('topEmployeesChart');
    if (topEmpCtx) {
        const topEmpData = @json($topEmployees);
        new Chart(topEmpCtx, {
            type: 'bar',
            data: {
                labels: topEmpData.map(e => e.name),
                datasets: [
                    {
                        label: 'Customers',
                        data: topEmpData.map(e => e.customers),
                        backgroundColor: primaryColor,
                    },
                    {
                        label: 'Purchase Orders',
                        data: topEmpData.map(e => e.purchase_orders),
                        backgroundColor: secondaryColor,
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Performance Comparison Chart
    const perfCompCtx = document.getElementById('performanceComparisonChart');
    if (perfCompCtx) {
        const compData = @json($performanceComparison);
        new Chart(perfCompCtx, {
            type: 'bar',
            data: {
                labels: ['Customers', 'Purchase Orders', 'Revenue (₹)'],
                datasets: [
                    {
                        label: 'Managers',
                        data: [
                            compData.managers.total_customers,
                            compData.managers.total_pos,
                            compData.managers.total_revenue / 1000, // Scale down for visibility
                        ],
                        backgroundColor: primaryColor,
                    },
                    {
                        label: 'Employees',
                        data: [
                            compData.employees.total_customers,
                            compData.employees.total_pos,
                            compData.employees.total_revenue / 1000, // Scale down for visibility
                        ],
                        backgroundColor: secondaryColor,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.dataIndex === 2) {
                                    label += '₹' + (context.parsed.y * 1000).toLocaleString('en-IN', {minimumFractionDigits: 2});
                                } else {
                                    label += context.parsed.y;
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
@endpush
@endsection
