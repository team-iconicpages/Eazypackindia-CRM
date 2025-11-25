<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email_or_phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $emailOrPhone = $this->input('email_or_phone');
        $password = $this->input('password');
        $remember = $this->boolean('remember');
        
        // Determine if input is email or phone
        $isEmail = filter_var($emailOrPhone, FILTER_VALIDATE_EMAIL);
        $isPhone = preg_match('/^[0-9]{10,15}$/', preg_replace('/[^0-9]/', '', $emailOrPhone));
        
        if (!$isEmail && !$isPhone) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                'email_or_phone' => 'Please enter a valid email address or phone number.',
            ]);
        }
        
        // Try to authenticate with email or phone
        $credentials = ['password' => $password];
        
        if ($isEmail) {
            $credentials['email'] = strtolower($emailOrPhone);
        } else {
            $credentials['phone'] = preg_replace('/[^0-9]/', '', $emailOrPhone);
        }
        
        // Custom authentication logic for email or phone
        $user = null;
        if ($isEmail) {
            $user = \App\Models\User::where('email', $credentials['email'])->first();
        } else {
            $user = \App\Models\User::where('phone', $credentials['phone'])->first();
        }
        
        if (!$user || !\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                'email_or_phone' => trans('auth.failed'),
            ]);
        }
        
        // Login the user (allow login even if pending approval)
        Auth::login($user, $remember);

        // Check if manager account is rejected
        if ($user->role === 'manager' && $user->status === 'rejected') {
            Auth::logout();
            RateLimiter::hit($this->throttleKey());
            
            throw ValidationException::withMessages([
                'email_or_phone' => 'Your account has been rejected. Please contact administrator.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email_or_phone')).'|'.$this->ip());
    }
}
