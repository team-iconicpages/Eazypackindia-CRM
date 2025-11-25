<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - EazyPack India</title>
    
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
        .font-snippet {
            font-family: 'Snippet', sans-serif;
        }
        .font-yantramanav {
            font-family: 'Yantramanav', sans-serif;
        }
        
        /* Mobile App-like Styles */
        @media (max-width: 1023px) {
            body {
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }
            
            /* Mobile Card Styles */
            .mobile-card {
                background: #ffffff;
                border-radius: 16px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
                padding: 16px;
                margin-bottom: 12px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid rgba(107, 201, 79, 0.1);
            }
            
            .mobile-card:active {
                transform: scale(0.98);
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            }
            
            /* Mobile Safe Area */
            .mobile-container {
                padding-left: env(safe-area-inset-left);
                padding-right: env(safe-area-inset-right);
                padding-bottom: env(safe-area-inset-bottom);
            }
            
            /* Better Mobile Typography */
            .mobile-title {
                font-size: 20px;
                font-weight: 700;
                line-height: 1.3;
                letter-spacing: -0.02em;
            }
            
            .mobile-subtitle {
                font-size: 14px;
                font-weight: 500;
                line-height: 1.4;
                color: #666;
            }
            
            .mobile-text {
                font-size: 15px;
                line-height: 1.5;
            }
            
            /* Mobile Button Styles */
            .mobile-btn {
                border-radius: 12px;
                padding: 14px 20px;
                font-weight: 600;
                font-size: 15px;
                transition: all 0.2s;
                -webkit-tap-highlight-color: transparent;
            }
            
            .mobile-btn:active {
                transform: scale(0.97);
            }
            
            /* Mobile Input Styles */
            .mobile-input {
                border-radius: 12px;
                padding: 14px 16px;
                font-size: 16px; /* Prevents zoom on iOS */
                border: 1.5px solid rgba(107, 201, 79, 0.2);
                transition: all 0.2s;
            }
            
            .mobile-input:focus {
                border-color: #6bc94f;
                outline: none;
                box-shadow: 0 0 0 3px rgba(107, 201, 79, 0.1);
            }
            
            /* Mobile List Item */
            .mobile-list-item {
                padding: 16px;
                border-bottom: 1px solid rgba(0, 0, 0, 0.06);
                transition: background-color 0.2s;
            }
            
            .mobile-list-item:active {
                background-color: rgba(107, 201, 79, 0.05);
            }
            
            /* Mobile Badge */
            .mobile-badge {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                line-height: 1;
            }
            
            /* Mobile Section Spacing */
            .mobile-section {
                margin-bottom: 24px;
            }
            
            /* Smooth Scrolling */
            html {
                scroll-behavior: smooth;
                -webkit-overflow-scrolling: touch;
            }
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        .animate-fade-in {
            animation: fadeIn 0.2s ease-out;
        }
    </style>
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    @stack('styles')
</head>
<body class="bg-white" style="font-family: 'Yantramanav', sans-serif;">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" style="background-color: #000000;">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between h-16 px-6 border-b" style="border-color: #6bc94f;">
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('images/logo.jpg') }}" alt="EazyPack India Logo" class="h-10 w-auto object-contain" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                        <h1 class="text-xl font-bold font-amaranth" style="color: #ffffff;">Eazypackindia</h1>
                    </div>
                    <button id="closeSidebar" class="lg:hidden hover:opacity-80" style="color: #6bc94f;">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 space-y-2">
                    <a href="@if(auth()->user()->role === 'admin'){{ route('admin.dashboard') }}@elseif(auth()->user()->role === 'manager'){{ route('manager.dashboard') }}@else{{ route('employee.dashboard') }}@endif" class="flex items-center px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('*.dashboard') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('*.dashboard') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('profile.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('profile.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Profile
                    </a>
                    
                    @if(auth()->user()->role === 'admin')
                    <!-- Products Dropdown -->
                    <div class="space-y-1">
                        <button onclick="toggleDropdown('productsDropdown')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.attributes.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.attributes.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span>Products</span>
                            </div>
                            <svg id="productsDropdownIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="productsDropdown" class="hidden ml-4 space-y-1 border-l-2 pl-4" style="border-color: rgba(107, 201, 79, 0.3);">
                            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('admin.products.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.products.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                All Products
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('admin.categories.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.categories.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Categories
                            </a>
                            <a href="{{ route('admin.attributes.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('admin.attributes.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.attributes.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                </svg>
                                Attributes
                            </a>
                        </div>
                    </div>
                    
                    <!-- Users Dropdown -->
                    <div class="space-y-1">
                        <button onclick="toggleDropdown('usersDropdown')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('admin.users.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.users.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <span>Users</span>
                            </div>
                            <svg id="usersDropdownIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="usersDropdown" class="hidden ml-4 space-y-1 border-l-2 pl-4" style="border-color: rgba(107, 201, 79, 0.3);">
                            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('admin.users.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.users.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                All Users
                            </a>
                            <a href="{{ route('admin.manager-employees.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('admin.manager-employees.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.manager-employees.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                Assign Employees
                            </a>
                            <a href="{{ route('admin.managers.approval') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('admin.managers.approval') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.managers.approval') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Manager Approval
                                @php
                                    $pendingCount = \App\Models\User::where('role', 'manager')->where('status', 'pending')->count();
                                @endphp
                                @if($pendingCount > 0)
                                <span class="ml-auto px-2 py-0.5 rounded-full text-xs font-bold" style="background-color: #6bc94f; color: #ffffff;">{{ $pendingCount }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                    
                    <a href="{{ route('admin.customers.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('admin.customers.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.customers.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Customers
                    </a>
                    
                    <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('admin.activity-logs.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('admin.activity-logs.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Activity Logs
                    </a>
                    @endif
                    
                    @if(auth()->user()->role === 'employee')
                    <!-- Customer Dropdown -->
                    <div class="space-y-1">
                        <button onclick="toggleDropdown('customerDropdown')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('customers.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('customers.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span>Customers</span>
                            </div>
                            <svg id="customerDropdownIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="customerDropdown" class="hidden ml-4 space-y-1 border-l-2 pl-4" style="border-color: rgba(107, 201, 79, 0.3);">
                            <a href="{{ route('customers.create') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('customers.create') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('customers.create') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Customer
                            </a>
                            <a href="{{ route('customers.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('customers.index') || request()->routeIs('customers.show') || request()->routeIs('customers.edit') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('customers.index') || request()->routeIs('customers.show') || request()->routeIs('customers.edit') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                View Customers
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if(auth()->user()->role === 'manager')
                    <!-- Products Dropdown -->
                    <div class="space-y-1">
                        <button onclick="toggleDropdown('managerProductsDropdown')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('manager.products.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('manager.products.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span>Products</span>
                            </div>
                            <svg id="managerProductsDropdownIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="managerProductsDropdown" class="hidden ml-4 space-y-1 border-l-2 pl-4" style="border-color: rgba(107, 201, 79, 0.3);">
                            <a href="{{ route('manager.products.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('manager.products.index') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('manager.products.index') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                All Products
                            </a>
                            <a href="{{ route('manager.products.create') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('manager.products.create') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('manager.products.create') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Product
                            </a>
                            <a href="{{ route('manager.products.import') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('manager.products.import') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('manager.products.import') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                Import CSV
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if(in_array(auth()->user()->role, ['manager', 'employee']))
                    <!-- Purchase Order Dropdown -->
                    <div class="space-y-1">
                        <button onclick="toggleDropdown('poDropdown')" class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('purchase-orders.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('purchase-orders.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>Purchase Order</span>
                            </div>
                            <svg id="poDropdownIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="poDropdown" class="hidden ml-4 space-y-1 border-l-2 pl-4" style="border-color: rgba(107, 201, 79, 0.3);">
                            <a href="{{ route('purchase-orders.create') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('purchase-orders.create') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('purchase-orders.create') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Create PO
                            </a>
                            <a href="{{ route('purchase-orders.index') }}" class="flex items-center px-4 py-2 rounded-lg transition-colors hover:opacity-80 text-sm {{ request()->routeIs('purchase-orders.index') || request()->routeIs('purchase-orders.show') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('purchase-orders.index') || request()->routeIs('purchase-orders.show') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                View All PO
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if(auth()->user()->role !== 'employee')
                    <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-colors hover:opacity-80 {{ request()->routeIs('reports.*') ? '' : '' }}" style="color: #ffffff; {{ request()->routeIs('reports.*') ? 'background-color: rgba(107, 201, 79, 0.1);' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Reports
                    </a>
                    @endif
                </nav>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navbar -->
            <header class="shadow-sm border-b" style="background-color: #ffffff; border-color: #6bc94f;">
                <div class="flex items-center justify-between h-16 px-4 lg:px-6 mobile-container">
                    <div class="flex items-center">
                        <button id="openSidebar" class="lg:hidden mr-4 hover:opacity-80" style="color: #000000;">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <h2 class="text-xl font-semibold font-amaranth" style="color: #000000;">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notification Bell -->
                        <div class="relative">
                            <button id="notificationButton" class="relative p-2 focus:outline-none hover:opacity-80" style="color: #000000;">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <span id="notificationBadge" class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 rounded-full" style="background-color: #ef4444;">0</span>
                            </button>
                            
                            <!-- Notification Overlay (Mobile) -->
                            <div id="notificationOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" style="backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);"></div>
                            
                            <!-- Notification Dropdown (Desktop) -->
                            <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 rounded-md shadow-lg z-50" style="background-color: #ffffff; border: 1px solid #6bc94f; max-height: 400px; overflow-y: auto;">
                                <div class="px-4 py-3 border-b flex items-center justify-between" style="border-color: #6bc94f;">
                                    <h3 class="text-sm font-semibold font-amaranth" style="color: #000000;">Notifications</h3>
                                    <div class="flex items-center gap-2">
                                        <button id="markAllRead" class="text-xs hover:opacity-80" style="color: #6bc94f;">Mark all as read</button>
                                        <button type="button" id="closeNotificationDropdown" class="text-gray-500 hover:text-gray-700 focus:outline-none cursor-pointer p-1" style="cursor: pointer;">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="pointer-events: none;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div id="notificationList" class="divide-y" style="border-color: #6bc94f;">
                                    <div class="px-4 py-3 text-center text-sm" style="color: #666;">Loading notifications...</div>
                                </div>
                                <div class="px-4 py-2 text-center border-t" style="border-color: #6bc94f;">
                                    <a href="{{ route('notifications.view-all') }}" id="viewAllNotifications" class="text-xs hover:opacity-80" style="color: #6bc94f;">View all</a>
                                </div>
                            </div>
                            
                            <!-- Notification Modal (Mobile) -->
                            <div id="notificationModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 lg:hidden">
                                <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[85vh] flex flex-col animate-fade-in" style="border: 1px solid #6bc94f;">
                                    <div class="px-4 py-3 border-b flex items-center justify-between" style="border-color: #6bc94f;">
                                        <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Notifications</h3>
                                        <button id="closeNotificationModal" class="text-gray-500 hover:text-gray-700">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <div id="notificationListMobile" class="flex-1 overflow-y-auto divide-y" style="border-color: #6bc94f;">
                                        <div class="px-4 py-3 text-center text-sm" style="color: #666;">Loading notifications...</div>
                                    </div>
                                    <div class="px-4 py-2 border-t flex items-center justify-between" style="border-color: #6bc94f;">
                                        <button id="markAllReadModal" class="text-xs hover:opacity-80" style="color: #6bc94f;">Mark all as read</button>
                                        <a href="{{ route('notifications.view-all') }}" id="viewAllNotificationsMobile" class="text-xs hover:opacity-80" style="color: #6bc94f;">View all</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="relative">
                            <button id="userMenuButton" class="flex items-center space-x-2 focus:outline-none hover:opacity-80" style="color: #000000;">
                                <span class="hidden sm:block font-medium">{{ auth()->user()->name }}</span>
                                <span class="px-3 py-1 rounded-full text-sm font-medium" style="background-color: #6bc94f; color: #ffffff;">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 z-50" style="background-color: #ffffff;">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:opacity-80" style="color: #000000;">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:opacity-80" style="color: #000000;">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 lg:p-6">
                @if(session('success'))
                    <div class="mb-4 border px-4 py-3 rounded relative" role="alert" style="background-color: rgba(107, 201, 79, 0.1); border-color: #6bc94f; color: #000000;">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-4 border px-4 py-3 rounded relative" role="alert" style="background-color: rgba(239, 68, 68, 0.1); border-color: #ef4444; color: #000000;">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif
                
                <div class="lg:px-6 lg:py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    
    <!-- Overlay for mobile sidebar -->
    <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
    
    <script>
        // Dropdown toggle function
        function toggleDropdown(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            const icon = document.getElementById(dropdownId + 'Icon');
            
            if (dropdown) {
                dropdown.classList.toggle('hidden');
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
            }
        }
        
        // Auto-expand dropdowns if current route matches
        document.addEventListener('DOMContentLoaded', function() {
            // Check if any route matches and expand parent dropdown
            @if(auth()->user()->role === 'admin')
                @if(request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.attributes.*'))
                    toggleDropdown('productsDropdown');
                @endif
                @if(request()->routeIs('admin.users.*') || request()->routeIs('admin.manager-employees.*'))
                    toggleDropdown('usersDropdown');
                @endif
            @endif
            
            @if(auth()->user()->role === 'employee')
                @if(request()->routeIs('customers.*'))
                    toggleDropdown('customerDropdown');
                @endif
            @endif
            
            @if(auth()->user()->role === 'manager')
                @if(request()->routeIs('manager.products.*'))
                    toggleDropdown('managerProductsDropdown');
                @endif
            @endif
            
            @if(in_array(auth()->user()->role, ['manager', 'employee']))
                @if(request()->routeIs('purchase-orders.*'))
                    toggleDropdown('poDropdown');
                @endif
            @endif
        });
        
        // Mobile sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const openSidebar = document.getElementById('openSidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenu = document.getElementById('userMenu');
        
        openSidebar.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
        });
        
        closeSidebar.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });
        
        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });
        
        // User menu toggle
        userMenuButton.addEventListener('click', () => {
            userMenu.classList.toggle('hidden');
        });
        
        // Close user menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!userMenuButton.contains(e.target) && !userMenu.contains(e.target)) {
                userMenu.classList.add('hidden');
            }
        });
        
        // Notification functionality
        const notificationButton = document.getElementById('notificationButton');
        const notificationDropdown = document.getElementById('notificationDropdown');
        const notificationList = document.getElementById('notificationList');
        const notificationBadge = document.getElementById('notificationBadge');
        const markAllRead = document.getElementById('markAllRead');
        
        let notifications = [];
        let unreadCount = 0;
        
        // Fetch notifications
        function fetchNotifications() {
            fetch('{{ route("notifications.index") }}', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                notifications = data.notifications;
                unreadCount = data.unread_count;
                updateNotificationBadge();
                renderNotifications();
            })
            .catch(error => {
                console.error('Error fetching notifications:', error);
            });
        }
        
        // Update notification badge
        function updateNotificationBadge() {
            if (unreadCount > 0) {
                notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                notificationBadge.classList.remove('hidden');
            } else {
                notificationBadge.classList.add('hidden');
            }
        }
        
        // Render notifications
        function renderNotifications() {
            const notificationHTML = notifications.length === 0 
                ? '<div class="px-4 py-3 text-center text-sm" style="color: #666;">No notifications</div>'
                : notifications.map(notification => {
                    const timeAgo = getTimeAgo(notification.created_at);
                    const isReadClass = notification.is_read ? '' : 'font-semibold';
                    const bgColor = notification.is_read ? '#ffffff' : 'rgba(107, 201, 79, 0.05)';
                    
                    return `
                        <div class="px-4 py-3 hover:opacity-80 cursor-pointer notification-item" data-id="${notification.id}" style="background-color: ${bgColor};" data-read="${notification.is_read}">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <p class="text-sm ${isReadClass}" style="color: #000000;">${notification.title}</p>
                                    <p class="text-xs mt-1" style="color: #666;">${notification.message}</p>
                                    <p class="text-xs mt-1" style="color: #999;">${timeAgo}</p>
                                </div>
                                ${notification.purchase_order_id ? `<a href="{{ url('/purchase-orders') }}/${notification.purchase_order_id}" class="ml-2 text-xs hover:opacity-80" style="color: #6bc94f;">View</a>` : ''}
                                ${notification.product_deletion_request_id ? `<a href="{{ url('/admin/product-deletions') }}" class="ml-2 text-xs hover:opacity-80" style="color: #6bc94f;">View</a>` : ''}
                            </div>
                        </div>
                    `;
                }).join('');
            
            // Update desktop notification list
            if (notificationList) {
                notificationList.innerHTML = notificationHTML;
            }
            
            // Update mobile notification list
            const notificationListMobile = document.getElementById('notificationListMobile');
            if (notificationListMobile) {
                notificationListMobile.innerHTML = notificationHTML;
            }
            
            // Add click handlers for both desktop and mobile
            document.querySelectorAll('.notification-item').forEach(item => {
                item.addEventListener('click', function() {
                    const notificationId = this.getAttribute('data-id');
                    const isRead = this.getAttribute('data-read') === 'true';
                    
                    if (!isRead) {
                        markNotificationAsRead(notificationId);
                    }
                    
                    const link = this.querySelector('a');
                    if (link) {
                        // Close mobile modal if open
                        const notificationModal = document.getElementById('notificationModal');
                        if (notificationModal && !notificationModal.classList.contains('hidden')) {
                            closeNotificationModal();
                        }
                        link.click();
                    }
                });
            });
        }
        
        // Mark notification as read
        function markNotificationAsRead(id) {
            fetch(`{{ url('/notifications') }}/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    unreadCount = Math.max(0, unreadCount - 1);
                    updateNotificationBadge();
                    fetchNotifications();
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }
        
        // Mark all as read
        if (markAllRead) {
            markAllRead.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                fetch('{{ route("notifications.read-all") }}', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        unreadCount = 0;
                        updateNotificationBadge();
                        fetchNotifications();
                    }
                })
                .catch(error => {
                    console.error('Error marking all as read:', error);
                });
            });
        }
        
        // Mobile notification elements
        const notificationModal = document.getElementById('notificationModal');
        const notificationOverlay = document.getElementById('notificationOverlay');
        const closeNotificationModalBtn = document.getElementById('closeNotificationModal');
        const markAllReadModal = document.getElementById('markAllReadModal');
        const viewAllNotificationsMobile = document.getElementById('viewAllNotificationsMobile');
        
        // Function to open notification modal (mobile)
        function openNotificationModal() {
            if (notificationModal) {
                notificationModal.classList.remove('hidden');
                if (notificationOverlay) {
                    notificationOverlay.classList.remove('hidden');
                }
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
                fetchNotifications();
            }
        }
        
        // Function to close notification modal (mobile)
        function closeNotificationModal() {
            if (notificationModal) {
                notificationModal.classList.add('hidden');
                if (notificationOverlay) {
                    notificationOverlay.classList.add('hidden');
                }
                document.body.style.overflow = ''; // Restore scrolling
            }
        }
        
        // Desktop close button
        const closeNotificationDropdown = document.getElementById('closeNotificationDropdown');
        
        // Function to close desktop dropdown
        function closeDesktopDropdown() {
            if (notificationDropdown) {
                notificationDropdown.classList.add('hidden');
            }
        }
        
        // Function to open desktop dropdown
        function openDesktopDropdown() {
            if (notificationDropdown) {
                notificationDropdown.classList.remove('hidden');
                fetchNotifications();
            }
        }
        
        // Toggle notification dropdown/modal - handle bell icon click
        if (notificationButton) {
            notificationButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Check if mobile view
                if (window.innerWidth < 1024) {
                    // Mobile: Open modal
                    openNotificationModal();
                } else {
                    // Desktop: Toggle dropdown
                    if (notificationDropdown) {
                        const isHidden = notificationDropdown.classList.contains('hidden');
                        if (isHidden) {
                            openDesktopDropdown();
                        } else {
                            closeDesktopDropdown();
                        }
                    }
                }
            });
        }
        
        // Close desktop dropdown button - handle clicks properly
        if (closeNotificationDropdown) {
            closeNotificationDropdown.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeDesktopDropdown();
            });
            
            // Also handle clicks on SVG inside the button
            const closeButtonSVG = closeNotificationDropdown.querySelector('svg');
            if (closeButtonSVG) {
                closeButtonSVG.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeDesktopDropdown();
                });
            }
        }
        
        // Close mobile modal handlers
        if (closeNotificationModalBtn) {
            closeNotificationModalBtn.addEventListener('click', closeNotificationModal);
        }
        
        if (notificationOverlay) {
            notificationOverlay.addEventListener('click', closeNotificationModal);
        }
        
        // Mark all as read (mobile)
        if (markAllReadModal) {
            markAllReadModal.addEventListener('click', function(e) {
                e.stopPropagation();
                if (markAllRead) {
                    markAllRead.click();
                }
            });
        }
        
        // View all notifications (mobile)
        if (viewAllNotificationsMobile) {
            viewAllNotificationsMobile.addEventListener('click', function() {
                closeNotificationModal();
            });
        }
        
        // Close dropdown when clicking outside (desktop only)
        document.addEventListener('click', (e) => {
            if (window.innerWidth >= 1024 && notificationDropdown) {
                // Don't close if clicking the notification button or its children (SVG, badge, etc.)
                if (notificationButton && notificationButton.contains(e.target)) {
                    return;
                }
                
                // Don't close if clicking the close button
                const closeBtn = document.getElementById('closeNotificationDropdown');
                if (closeBtn && closeBtn.contains(e.target)) {
                    return;
                }
                
                // Don't close if clicking inside the dropdown content
                if (notificationDropdown.contains(e.target)) {
                    return;
                }
                
                // Close if clicking outside and dropdown is open
                if (!notificationDropdown.classList.contains('hidden')) {
                    closeDesktopDropdown();
                }
            }
        });
        
        // Close dropdown on Escape key (desktop)
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth >= 1024) {
                if (!notificationDropdown.classList.contains('hidden')) {
                    notificationDropdown.classList.add('hidden');
                }
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                // Desktop: Close mobile modal if open
                if (notificationModal && !notificationModal.classList.contains('hidden')) {
                    closeNotificationModal();
                }
            }
        });
        
        // Get time ago
        function getTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffInSeconds = Math.floor((now - date) / 1000);
            
            if (diffInSeconds < 60) return 'Just now';
            if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
            if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
            if (diffInSeconds < 604800) return Math.floor(diffInSeconds / 86400) + ' days ago';
            return date.toLocaleDateString();
        }
        
        // Fetch notifications on page load
        fetchNotifications();
        
        // Refresh notifications every 30 seconds
        setInterval(fetchNotifications, 30000);
    </script>
    
    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    @stack('scripts')
</body>
</html>

