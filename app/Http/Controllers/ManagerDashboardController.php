<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PurchaseOrder;
use App\Models\Customer;
use App\Models\ProductDeletionRequest;
use Illuminate\Http\Request;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $manager = auth()->user();
        
        // Get only assigned employees
        $assignedEmployees = User::where('manager_id', $manager->id)
            ->where('role', 'employee')
            ->get();
        
        $employeeIds = $assignedEmployees->pluck('id');
        
        // Employee-wise statistics
        $employeeStats = [];
        $totalCustomers = 0;
        $totalPurchaseOrders = 0;
        $totalRevenue = 0;
        
        foreach ($assignedEmployees as $employee) {
            $customersCount = Customer::where('created_by', $employee->id)->count();
            $poCount = PurchaseOrder::where('created_by', $employee->id)->count();
            $revenue = PurchaseOrder::where('created_by', $employee->id)->sum('total_amount');
            
            $totalCustomers += $customersCount;
            $totalPurchaseOrders += $poCount;
            $totalRevenue += $revenue;
            
            $employeeStats[] = [
                'employee' => $employee,
                'customers_count' => $customersCount,
                'purchase_orders_count' => $poCount,
                'revenue' => $revenue,
                'recent_customers' => Customer::where('created_by', $employee->id)->latest()->take(3)->get(),
                'recent_purchase_orders' => PurchaseOrder::where('created_by', $employee->id)
                    ->with('customer')
                    ->latest()
                    ->take(3)
                    ->get(),
            ];
        }
        
        // Chart Data - Pie Chart (Employee distribution by performance)
        $pieChartData = [];
        foreach ($employeeStats as $stat) {
            $pieChartData[] = [
                'label' => $stat['employee']->name,
                'value' => $stat['purchase_orders_count'] + $stat['customers_count'],
            ];
        }
        
        // Chart Data - Bar Graph (Monthly performance)
        $barChartData = $this->getMonthlyPerformanceData($employeeIds);
        
        // Chart Data - Performance Statistics
        $performanceStats = [
            'top_performer' => $this->getTopPerformer($employeeStats),
            'average_customers' => $assignedEmployees->count() > 0 ? round($totalCustomers / $assignedEmployees->count(), 2) : 0,
            'average_pos' => $assignedEmployees->count() > 0 ? round($totalPurchaseOrders / $assignedEmployees->count(), 2) : 0,
            'total_revenue' => $totalRevenue,
        ];

        // Product Deletion Requests by this manager
        $deletionRequests = ProductDeletionRequest::with(['product', 'reviewedBy'])
            ->where('requested_by', $manager->id)
            ->latest()
            ->take(5)
            ->get();

        return view('manager.dashboard', compact(
            'assignedEmployees',
            'employeeStats',
            'pieChartData',
            'barChartData',
            'performanceStats',
            'totalCustomers',
            'totalPurchaseOrders',
            'totalRevenue',
            'deletionRequests'
        ));
    }
    
    private function getMonthlyPerformanceData($employeeIds)
    {
        $months = [];
        $data = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('M Y');
            $months[] = $monthKey;
            
            $customers = Customer::whereIn('created_by', $employeeIds)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $pos = PurchaseOrder::whereIn('created_by', $employeeIds)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $data[] = [
                'customers' => $customers,
                'purchase_orders' => $pos,
            ];
        }
        
        return [
            'months' => $months,
            'data' => $data,
        ];
    }
    
    private function getTopPerformer($employeeStats)
    {
        if (empty($employeeStats)) {
            return null;
        }
        
        $topPerformer = $employeeStats[0];
        $maxScore = $employeeStats[0]['purchase_orders_count'] + $employeeStats[0]['customers_count'];
        
        foreach ($employeeStats as $stat) {
            $score = $stat['purchase_orders_count'] + $stat['customers_count'];
            if ($score > $maxScore) {
                $maxScore = $score;
                $topPerformer = $stat;
            }
        }
        
        return $topPerformer;
    }
    
    public function getEmployeeDetails($employeeId)
    {
        $manager = auth()->user();
        
        // Verify employee is assigned to this manager
        $employee = User::where('id', $employeeId)
            ->where('manager_id', $manager->id)
            ->where('role', 'employee')
            ->firstOrFail();
        
        // Get detailed statistics
        $customers = Customer::where('created_by', $employee->id)->get();
        $purchaseOrders = PurchaseOrder::where('created_by', $employee->id)
            ->with(['customer', 'items'])
            ->get();
        
        // Monthly breakdown
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('M Y');
            
            $monthlyData[] = [
                'month' => $monthKey,
                'customers' => Customer::where('created_by', $employee->id)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'purchase_orders' => PurchaseOrder::where('created_by', $employee->id)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'revenue' => PurchaseOrder::where('created_by', $employee->id)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('total_amount'),
            ];
        }
        
        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
            ],
            'total_customers' => $customers->count(),
            'total_purchase_orders' => $purchaseOrders->count(),
            'total_revenue' => $purchaseOrders->sum('total_amount'),
            'monthly_data' => $monthlyData,
            'recent_customers' => $customers->take(5)->map(function($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'created_at' => $customer->created_at->format('M d, Y'),
                ];
            }),
            'recent_purchase_orders' => $purchaseOrders->take(5)->map(function($po) {
                return [
                    'id' => $po->id,
                    'po_number' => $po->po_number,
                    'total_amount' => $po->total_amount,
                    'customer_name' => $po->customer->name ?? 'N/A',
                    'created_at' => $po->created_at->format('M d, Y'),
                ];
            }),
        ]);
    }
}

