<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ManagerEmployeeController extends Controller
{
    public function index()
    {
        $managers = User::where('role', 'manager')->with('assignedEmployees')->get();
        $employees = User::where('role', 'employee')->with('manager')->get();
        
        return view('admin.manager-employees.index', compact('managers', 'employees'));
    }

    public function assign(Request $request)
    {
        $request->validate([
            'manager_id' => 'required|exists:users,id',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:users,id',
        ]);

        $manager = User::findOrFail($request->manager_id);
        
        if ($manager->role !== 'manager') {
            return back()->withErrors(['manager_id' => 'Selected user must be a manager.']);
        }
        
        // Assign employees to manager
        foreach ($request->employee_ids as $employeeId) {
            $employee = User::findOrFail($employeeId);
            if ($employee->role === 'employee') {
                $employee->manager_id = $manager->id;
                $employee->save();
            }
        }

        return redirect()->route('admin.manager-employees.index')->with('success', 'Employees assigned successfully.');
    }

    public function unassign(Request $request, $employeeId)
    {
        $employee = User::findOrFail($employeeId);
        $employee->manager_id = null;
        $employee->save();

        return redirect()->route('admin.manager-employees.index')->with('success', 'Employee unassigned successfully.');
    }
}

