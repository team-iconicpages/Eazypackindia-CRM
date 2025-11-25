<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>419 - Page Expired | EazyPack India</title>
    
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
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-rotate {
            animation: rotate 2s linear infinite;
        }
    </style>
</head>
<body class="bg-white" style="font-family: 'Yantramanav', sans-serif;">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-2xl w-full text-center">
            <div class="mb-8">
                <svg class="w-48 h-48 mx-auto animate-rotate" style="color: #f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            
            <h1 class="text-8xl font-bold font-amaranth mb-4" style="color: #f59e0b;">419</h1>
            <h2 class="text-3xl font-bold font-amaranth mb-4" style="color: #000000;">Page Expired</h2>
            <p class="text-lg mb-2" style="color: #666;">
                Your session has expired due to inactivity.
            </p>
            <p class="text-base mb-8" style="color: #666;">
                Please refresh the page and try again.
            </p>
            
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
                <button onclick="window.location.reload()" class="px-8 py-3 rounded-lg text-base font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                    Refresh Page
                </button>
            </div>
            
            <div class="mt-8 p-4 rounded-lg" style="background-color: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2);">
                <p class="text-sm mb-2" style="color: #666;">
                    <strong style="color: #000000;">What happened?</strong>
                </p>
                <p class="text-xs text-left" style="color: #666;">
                    This error occurs when your session token has expired. This usually happens when:
                </p>
                <ul class="text-xs text-left mt-2 space-y-1" style="color: #666;">
                    <li>• You've been inactive for too long</li>
                    <li>• Your browser's security settings blocked the request</li>
                    <li>• The page was open for an extended period</li>
                </ul>
                <p class="text-xs mt-3" style="color: #666;">
                    Simply refresh the page or go back to your dashboard to continue.
                </p>
            </div>
        </div>
    </div>
</body>
</html>

