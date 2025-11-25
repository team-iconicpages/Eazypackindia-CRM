<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Waiting for Approval | EazyPack India</title>
    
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
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .animate-pulse-slow {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin 3s linear infinite;
        }
    </style>
</head>
<body class="bg-white" style="font-family: 'Yantramanav', sans-serif;">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-2xl w-full text-center">
            <div class="mb-8">
                <div class="relative inline-block">
                    <svg class="w-32 h-32 mx-auto animate-spin-slow" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 animate-pulse-slow" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <h1 class="text-4xl font-bold font-amaranth mb-4" style="color: #6bc94f;">Waiting for Approval</h1>
            <h2 class="text-2xl font-semibold font-amaranth mb-4" style="color: #000000;">Your Account is Pending Admin Approval</h2>
            
            <div class="bg-white rounded-lg shadow-lg p-8 mb-6" style="border: 2px solid rgba(107, 201, 79, 0.3);">
                <p class="text-lg mb-4" style="color: #666;">
                    Hello <strong style="color: #000000;">{{ auth()->user()->name }}</strong>,
                </p>
                <p class="text-base mb-4" style="color: #666;">
                    Your manager account registration has been received successfully. Your account is currently pending approval from the administrator.
                </p>
                <p class="text-base mb-6" style="color: #666;">
                    You will be notified once your account has been approved. Once approved, you will have full access to the manager dashboard and all manager features.
                </p>
                
                <div class="bg-gradient-to-r rounded-lg p-4 mb-6" style="background: linear-gradient(135deg, rgba(107, 201, 79, 0.1) 0%, rgba(107, 201, 79, 0.05) 100%); border: 1px solid rgba(107, 201, 79, 0.2);">
                    <p class="text-sm font-semibold mb-2" style="color: #000000;">Account Details:</p>
                    <div class="text-left space-y-2">
                        <p class="text-sm" style="color: #666;">
                            <strong style="color: #000000;">Name:</strong> {{ auth()->user()->name }}
                        </p>
                        @if(auth()->user()->email)
                            <p class="text-sm" style="color: #666;">
                                <strong style="color: #000000;">Email:</strong> {{ auth()->user()->email }}
                            </p>
                        @endif
                        @if(auth()->user()->phone)
                            <p class="text-sm" style="color: #666;">
                                <strong style="color: #000000;">Phone:</strong> {{ auth()->user()->phone }}
                            </p>
                        @endif
                        <p class="text-sm" style="color: #666;">
                            <strong style="color: #000000;">Role:</strong> {{ ucfirst(auth()->user()->role) }}
                        </p>
                        <p class="text-sm" style="color: #666;">
                            <strong style="color: #000000;">Status:</strong> 
                            <span class="px-2 py-1 rounded text-xs font-semibold" style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                Pending Approval
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-8 py-3 rounded-lg text-base font-semibold text-white transition-all duration-200 hover:shadow-lg hover:opacity-90" style="background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);">
                        Logout
                    </button>
                </form>
                <button onclick="window.location.reload()" class="px-8 py-3 rounded-lg text-base font-semibold transition-all duration-200 hover:shadow-md" style="border: 2px solid #6bc94f; color: #6bc94f; background-color: #ffffff;">
                    Refresh Status
                </button>
            </div>
            
            <p class="mt-8 text-sm" style="color: #999;">
                If you have any questions, please contact your administrator.
            </p>
        </div>
    </div>
</body>
</html>

