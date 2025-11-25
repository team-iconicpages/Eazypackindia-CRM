<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get employee's own stats
        $totalCustomers = Customer::where('created_by', $user->id)->count();
        $totalPOs = PurchaseOrder::where('created_by', $user->id)->count();
        
        // Get recent customers
        $recentCustomers = Customer::where('created_by', $user->id)
            ->latest()
            ->take(5)
            ->get();
        
        // Get recent purchase orders
        $recentPOs = PurchaseOrder::where('created_by', $user->id)
            ->with('customer')
            ->latest()
            ->take(5)
            ->get();
        
        return view('employee.dashboard', compact('totalCustomers', 'totalPOs', 'recentCustomers', 'recentPOs'));
    }
}

