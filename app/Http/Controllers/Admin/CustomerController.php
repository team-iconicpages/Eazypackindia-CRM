<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with('createdBy');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('customer_code', 'like', '%' . $search . '%')
                  ->orWhere('company_name', 'like', '%' . $search . '%');
            });
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Filter by state
        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        // Filter by created by (employee)
        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        // Get unique cities and states for filters
        $cities = Customer::whereNotNull('city')->distinct()->orderBy('city')->pluck('city');
        $states = Customer::whereNotNull('state')->distinct()->orderBy('state')->pluck('state');
        
        // Get employees for filter
        $employees = User::where('role', 'employee')->orderBy('name')->get();

        return view('admin.customers.index', compact('customers', 'cities', 'states', 'employees'));
    }

    public function show(Customer $customer)
    {
        $customer->load('createdBy');
        return view('admin.customers.show', compact('customer'));
    }
}

