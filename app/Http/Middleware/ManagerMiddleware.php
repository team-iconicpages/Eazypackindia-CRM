<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManagerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $userRole = strtolower(trim($user->role ?? ''));

        if ($userRole !== 'manager') {
            abort(403, 'Unauthorized access. Your role: ' . ($user->role ?? 'none'));
        }

        // Check if manager is pending approval
        if ($user->status === 'pending') {
            return redirect()->route('waiting-approval');
        }

        // Check if manager account is rejected
        if ($user->status === 'rejected') {
            abort(403, 'Your account has been rejected. Please contact administrator.');
        }

        return $next($request);
    }
}

