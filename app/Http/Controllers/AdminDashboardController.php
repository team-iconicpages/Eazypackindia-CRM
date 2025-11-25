<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use App\Models\PurchaseOrder;
use App\Models\ProductDeletionRequest;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalManagers = User::where('role', 'manager')->count();
        $totalEmployees = User::where('role', 'employee')->count();
        $totalCustomers = Customer::count();
        $totalPurchaseOrders = PurchaseOrder::count();
        $totalRevenue = PurchaseOrder::sum('total_amount');
        
        // Get all managers with their assigned employees
        $managers = User::where('role', 'manager')->with('assignedEmployees')->get();
        $employees = User::where('role', 'employee')->with('manager')->get();
        
        // Manager Performance Data
        $managerPerformanceData = [];
        $managerEmployeeDistribution = [];
        
        foreach ($managers as $manager) {
            $assignedEmployees = $manager->assignedEmployees;
            $employeeIds = $assignedEmployees->pluck('id');
            
            $customersCount = Customer::whereIn('created_by', $employeeIds)->count();
            $poCount = PurchaseOrder::whereIn('created_by', $employeeIds)->count();
            $revenue = PurchaseOrder::whereIn('created_by', $employeeIds)->sum('total_amount');
            
            $managerPerformanceData[] = [
                'name' => $manager->name,
                'employees' => $assignedEmployees->count(),
                'customers' => $customersCount,
                'purchase_orders' => $poCount,
                'revenue' => $revenue,
            ];
            
            $managerEmployeeDistribution[] = [
                'label' => $manager->name,
                'value' => $assignedEmployees->count(),
            ];
        }
        
        // Employee Performance Data
        $employeePerformanceData = [];
        $topEmployees = [];
        
        foreach ($employees as $employee) {
            $customersCount = Customer::where('created_by', $employee->id)->count();
            $poCount = PurchaseOrder::where('created_by', $employee->id)->count();
            $revenue = PurchaseOrder::where('created_by', $employee->id)->sum('total_amount');
            
            $employeePerformanceData[] = [
                'name' => $employee->name,
                'manager' => $employee->manager ? $employee->manager->name : 'Unassigned',
                'customers' => $customersCount,
                'purchase_orders' => $poCount,
                'revenue' => $revenue,
                'score' => $customersCount + $poCount,
            ];
        }
        
        // Sort and get top 10 employees
        usort($employeePerformanceData, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        $topEmployees = array_slice($employeePerformanceData, 0, 10);
        
        // Monthly Trends (Last 6 months)
        $monthlyTrends = $this->getMonthlyTrends();
        
        // Role Distribution
        $roleDistribution = [
            ['label' => 'Admins', 'value' => $totalAdmins],
            ['label' => 'Managers', 'value' => $totalManagers],
            ['label' => 'Employees', 'value' => $totalEmployees],
        ];
        
        // Manager vs Employee Performance Comparison
        $performanceComparison = [
            'managers' => [
                'total_customers' => array_sum(array_column($managerPerformanceData, 'customers')),
                'total_pos' => array_sum(array_column($managerPerformanceData, 'purchase_orders')),
                'total_revenue' => array_sum(array_column($managerPerformanceData, 'revenue')),
            ],
            'employees' => [
                'total_customers' => array_sum(array_column($employeePerformanceData, 'customers')),
                'total_pos' => array_sum(array_column($employeePerformanceData, 'purchase_orders')),
                'total_revenue' => array_sum(array_column($employeePerformanceData, 'revenue')),
            ],
        ];

        // Product Deletion Requests
        $pendingDeletionRequests = ProductDeletionRequest::with(['product', 'requestedBy'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalManagers',
            'totalEmployees',
            'totalCustomers',
            'totalPurchaseOrders',
            'totalRevenue',
            'managerPerformanceData',
            'managerEmployeeDistribution',
            'employeePerformanceData',
            'topEmployees',
            'monthlyTrends',
            'roleDistribution',
            'performanceComparison',
            'pendingDeletionRequests'
        ));
    }
    
    private function getMonthlyTrends()
    {
        $months = [];
        $customersData = [];
        $posData = [];
        $revenueData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('M Y');
            $months[] = $monthKey;
            
            $customersData[] = Customer::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $posData[] = PurchaseOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $revenueData[] = PurchaseOrder::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
        }
        
        return [
            'months' => $months,
            'customers' => $customersData,
            'purchase_orders' => $posData,
            'revenue' => $revenueData,
        ];
    }
}

