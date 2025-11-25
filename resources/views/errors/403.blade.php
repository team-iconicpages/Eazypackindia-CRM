<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>403 - Unauthorized Access | EazyPack India</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amaranth:wght@400;700&family=Snippet&family=Yantramanav:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'crm-green': '#6bc94f',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Yantramanav', sans-serif;
        }
        .font-amaranth {
            font-family: 'Amaranth', sans-serif;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }
    </style>
</head>
<body class="bg-white" style="font-family: 'Yantramanav', sans-serif;">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-2xl w-full text-center">
            <div class="mb-8">
                <svg class="w-48 h-48 mx-auto animate-shake" style="color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            
            <h1 class="text-8xl font-bold font-amaranth mb-4" style="color: #ef4444;">403</h1>
            <h2 class="text-3xl font-bold font-amaranth mb-4" style="color: #000000;">Unauthorized Access</h2>
            <p class="text-lg mb-2" style="color: #666;">
                You don't have permission to access this page.
            </p>
            @if(isset($exception) && $exception->getMessage())
                <p class="text-base mb-8 px-4 py-2 rounded-lg inline-block" style="background-color: rgba(239, 68, 68, 0.1); color: #dc2626;">
                    {{ $exception->getMessage() }}
                </p>
            @else
                <p class="text-base mb-8" style="color: #999;">
                    This page is restricted to authorized users only.
                </p>
            @endif
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @auth
                    @php
                        $role = auth()->user()->role;
                        $dashboardRoute = match($role) {
                            'admin' => route('admin.dashboard'),
                            'manager' => route('manager.dashboard'),
                            'employee' => route('employee.dashboard'),
                            default => route('dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="px-8 py-3 rounded-lg text-base font-semibold text-white transition-all duration-200 hover:shadow-lg hover:opacity-90" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-3 rounded-lg text-base font-semibold text-white transition-all duration-200 hover:shadow-lg hover:opacity-90" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                        Go to Login
                    </a>
                @endauth
                <button onclick="window.history.back()" class="px-8 py-3 rounded-lg text-base font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                    Go Back
                </button>
            </div>
            
            @auth
            <div class="mt-8 p-4 rounded-lg" style="background-color: rgba(107, 201, 79, 0.05); border: 1px solid rgba(107, 201, 79, 0.2);">
                <p class="text-sm mb-2" style="color: #666;">
                    <strong style="color: #000000;">Current Role:</strong> {{ ucfirst(auth()->user()->role) }}
                </p>
                <p class="text-xs" style="color: #999;">
                    If you believe you should have access to this page, please contact your administrator.
                </p>
            </div>
            @endauth
        </div>
    </div>
</body>
</html>

