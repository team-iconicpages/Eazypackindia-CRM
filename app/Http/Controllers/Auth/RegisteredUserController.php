<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $emailOrPhone = $request->input('email_or_phone');
        
        // Determine if input is email or phone
        $isEmail = filter_var($emailOrPhone, FILTER_VALIDATE_EMAIL);
        $cleanedPhone = preg_replace('/[^0-9]/', '', $emailOrPhone);
        $isPhone = preg_match('/^[0-9]{10,15}$/', $cleanedPhone);
        
        // Basic validation
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email_or_phone' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:employee,manager'],
        ]);
        
        // Validate email or phone format
        if (!$isEmail && !$isPhone) {
            return back()->withErrors([
                'email_or_phone' => 'Please enter a valid email address or phone number (10-15 digits).'
            ])->withInput();
        }
        
        // Check uniqueness
        if ($isEmail) {
            $normalizedEmail = strtolower($emailOrPhone);
            if (User::where('email', $normalizedEmail)->exists()) {
                return back()->withErrors([
                    'email_or_phone' => 'This email address is already registered.'
                ])->withInput();
            }
        } else {
            if (User::where('phone', $cleanedPhone)->exists()) {
                return back()->withErrors([
                    'email_or_phone' => 'This phone number is already registered.'
                ])->withInput();
            }
        }

        // Set role from form (Employee or Manager only)
        // Admin role cannot be registered through public registration
        $role = $validated['role'];
        
        // Ensure admin role cannot be set through registration
        if ($role === 'admin') {
            return back()->withErrors(['role' => 'Admin registration is not allowed.'])->withInput();
        }

        // Set status: Managers need approval, Employees are auto-approved
        $status = $role === 'manager' ? 'pending' : 'approved';

        // Prepare user data
        $userData = [
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role' => $role,
            'status' => $status,
        ];
        
        // Add email or phone based on input (at least one is required)
        if ($isEmail) {
            $userData['email'] = strtolower($emailOrPhone);
            $userData['phone'] = null;
        } elseif ($isPhone) {
            $userData['phone'] = $cleanedPhone;
            $userData['email'] = null;
        } else {
            return back()->withErrors([
                'email_or_phone' => 'Please provide either a valid email address or phone number.'
            ])->withInput();
        }

        $user = User::create($userData);

        event(new Registered($user));

        // Only login if approved (employees are auto-approved)
        if ($status === 'approved') {
            Auth::login($user);
            
            // Redirect based on user role
            return match($role) {
                'admin' => redirect(route('admin.dashboard', absolute: false)),
                'manager' => redirect(route('manager.dashboard', absolute: false)),
                'employee' => redirect(route('employee.dashboard', absolute: false)),
                default => redirect(route('dashboard', absolute: false)),
            };
        } else {
            // Manager registration pending approval
            return redirect()->route('login')->with('success', 'Your registration is pending admin approval. You will be notified once approved.');
        }
    }
}
