<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // If manager, show only assigned employees
        if ($user->role === 'manager') {
            $assignedEmployees = User::where('manager_id', $user->id)
                ->where('role', 'employee')
                ->get();
            
            $employeeIds = $assignedEmployees->pluck('id');
            
            // Calculate analytics for assigned employees
            $totalCustomers = Customer::whereIn('created_by', $employeeIds)->count();
            $totalPurchaseOrders = PurchaseOrder::whereIn('created_by', $employeeIds)->count();
            $totalRevenue = PurchaseOrder::whereIn('created_by', $employeeIds)->sum('total_amount');
            
            // Employee-wise analytics
            $employeeAnalytics = [];
            foreach ($assignedEmployees as $employee) {
                $customersCount = Customer::where('created_by', $employee->id)->count();
                $poCount = PurchaseOrder::where('created_by', $employee->id)->count();
                $revenue = PurchaseOrder::where('created_by', $employee->id)->sum('total_amount');
                
                $employeeAnalytics[] = [
                    'employee' => $employee,
                    'customers_count' => $customersCount,
                    'purchase_orders_count' => $poCount,
                    'revenue' => $revenue,
                ];
            }
            
            return view('reports.index', compact(
                'assignedEmployees',
                'totalCustomers',
                'totalPurchaseOrders',
                'totalRevenue',
                'employeeAnalytics'
            ));
        }
        
        // Admin view - show all users
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalManagers = User::where('role', 'manager')->count();
        $totalEmployees = User::where('role', 'employee')->count();
        
        $recentUsers = User::latest()->take(10)->get();
        
        return view('reports.index', compact('totalUsers', 'totalAdmins', 'totalManagers', 'totalEmployees', 'recentUsers'));
    }
}

