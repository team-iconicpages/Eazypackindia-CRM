<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ManagerApprovalController extends Controller
{
    public function index()
    {
        $pendingManagers = User::where('role', 'manager')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);
        
        $rejectedManagers = User::where('role', 'manager')
            ->where('status', 'rejected')
            ->latest()
            ->paginate(10);
        
        return view('admin.managers.approval', compact('pendingManagers', 'rejectedManagers'));
    }

    public function approve(User $manager)
    {
        if ($manager->role !== 'manager') {
            return back()->with('error', 'Only managers can be approved.');
        }

        $manager->update(['status' => 'approved']);

        return back()->with('success', 'Manager approved successfully.');
    }

    public function reject(User $manager)
    {
        if ($manager->role !== 'manager') {
            return back()->with('error', 'Only managers can be rejected.');
        }

        $manager->update(['status' => 'rejected']);

        return back()->with('success', 'Manager rejected.');
    }
}

