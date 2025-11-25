<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'nullable|string|max:50|unique:customers,customer_code',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'company_name' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = auth()->id();
        
        // Auto-generate customer_code if not provided
        if (empty($validated['customer_code'])) {
            // Get the next customer ID (will be assigned after creation)
            $nextId = Customer::max('id') ? Customer::max('id') + 1 : 1;
            $validated['customer_code'] = 'CUST' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            
            // Ensure uniqueness (in case of gaps in IDs)
            while (Customer::where('customer_code', $validated['customer_code'])->exists()) {
                $nextId++;
                $validated['customer_code'] = 'CUST' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            }
        }

        $customer = Customer::create($validated);

        // Log activity
        $this->logActivity(
            'customer_created',
            auth()->user()->name . ' created customer: ' . $customer->name . ' (Code: ' . $customer->customer_code . ')',
            $customer,
            ['customer_code' => $customer->customer_code, 'email' => $customer->email]
        );

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|max:50|unique:customers,customer_code,' . $customer->id,
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'company_name' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);

        // Log activity
        $this->logActivity(
            'customer_updated',
            auth()->user()->name . ' updated customer: ' . $customer->name . ' (Code: ' . $customer->customer_code . ')',
            $customer
        );

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customerName = $customer->name;
        $customerCode = $customer->customer_code;
        
        $customer->delete();

        // Log activity
        $this->logActivity(
            'customer_deleted',
            auth()->user()->name . ' deleted customer: ' . $customerName . ' (Code: ' . $customerCode . ')',
            null,
            ['customer_name' => $customerName, 'customer_code' => $customerCode]
        );

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}

