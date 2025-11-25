<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')
            ->whereIn('user_role', ['manager', 'employee'])
            ->orderBy('created_at', 'desc');

        // Apply date filter
        $filter = $request->get('filter', 'all');
        $now = now();

        switch ($filter) {
            case 'daily':
                $query->whereDate('created_at', $now->toDateString());
                break;
            case 'weekly':
                $startOfWeek = $now->copy()->startOfWeek();
                $endOfWeek = $now->copy()->endOfWeek();
                $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                break;
            case 'monthly':
                $query->whereMonth('created_at', $now->month)
                      ->whereYear('created_at', $now->year);
                break;
            case 'yearly':
                $query->whereYear('created_at', $now->year);
                break;
            default:
                // 'all' - no filter
                break;
        }

        // Apply role filter
        if ($request->filled('role')) {
            $query->where('user_role', $request->role);
        }

        // Apply action filter
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('user_name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('action', 'like', '%' . $search . '%');
            });
        }

        // AJAX request - return JSON for pagination
        if ($request->ajax()) {
            $logs = $query->paginate(20);
            return response()->json([
                'html' => view('admin.activity-logs.partials.logs-table', compact('logs'))->render(),
                'pagination' => view('admin.activity-logs.partials.pagination', compact('logs'))->render(),
            ]);
        }

        $logs = $query->paginate(20);

        // Get unique actions for filter
        $actions = ActivityLog::whereIn('user_role', ['manager', 'employee'])
            ->distinct()
            ->pluck('action')
            ->sort()
            ->values();

        return view('admin.activity-logs.index', compact('logs', 'actions', 'filter'));
    }
}
