@extends('layouts.dashboard')

@section('title', 'Manager Approval')
@section('page-title', 'Manager Approval Requests')

@section('content')
<div class="space-y-6">
    @if(session('success'))
    <div class="rounded-lg shadow p-4" style="background-color: #efe; border: 1px solid #6bc94f;">
        <p style="color: #060;">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="rounded-lg shadow p-4" style="background-color: #fee; border: 1px solid #f66;">
        <p style="color: #600;">{{ session('error') }}</p>
    </div>
    @endif

    <!-- Pending Managers -->
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Pending Approval ({{ $pendingManagers->total() }})</h3>

        @if($pendingManagers->count() > 0)
        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full" style="border: 1px solid #6bc94f;">
                <thead>
                    <tr style="background-color: rgba(107, 201, 79, 0.1);">
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Registered Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingManagers as $manager)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $manager->name }}</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $manager->email }}</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #6bc94f;">{{ $manager->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 text-sm" style="border-bottom: 1px solid #6bc94f;">
                            <span class="px-2 py-1 rounded text-xs font-semibold" style="background-color: #ffa500; color: #ffffff;">Pending</span>
                        </td>
                        <td class="px-4 py-3 text-sm" style="border-bottom: 1px solid #6bc94f;">
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.managers.approve', $manager) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded text-sm hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.managers.reject', $manager) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded text-sm hover:opacity-80" style="background-color: #f66; color: #ffffff;">Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden mobile-container px-4 py-3 space-y-3">
            @foreach($pendingManagers as $index => $manager)
            <div class="mobile-card animate-fade-in-up" style="animation-delay: {{ $index * 0.03 }}s;">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="mobile-title mb-1.5" style="color: #000000;">{{ $manager->name }}</h4>
                        <p class="mobile-text mb-2" style="color: #666;">{{ $manager->email }}</p>
                        <p class="mobile-subtitle mb-2">Registered: {{ $manager->created_at->format('d M Y, h:i A') }}</p>
                        <span class="mobile-badge" style="background-color: #ffa500; color: #ffffff;">Pending</span>
                    </div>
                </div>
                
                <div class="pt-3 flex gap-2">
                    <form method="POST" action="{{ route('admin.managers.approve', $manager) }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full mobile-btn text-center" style="background-color: #6bc94f; color: #ffffff;">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('admin.managers.reject', $manager) }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full mobile-btn text-center" style="background-color: #f66; color: #ffffff;">Reject</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $pendingManagers->links() }}
        </div>
        @else
        <div class="text-center py-8">
            <p class="text-gray-500">No pending manager approvals.</p>
        </div>
        @endif
    </div>

    <!-- Rejected Managers -->
    @if($rejectedManagers->count() > 0)
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #f66;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Rejected Managers ({{ $rejectedManagers->total() }})</h3>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full" style="border: 1px solid #f66;">
                <thead>
                    <tr style="background-color: rgba(255, 102, 102, 0.1);">
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #f66;">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #f66;">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #f66;">Registered Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #f66;">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #f66;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rejectedManagers as $manager)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #f66;">{{ $manager->name }}</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #f66;">{{ $manager->email }}</td>
                        <td class="px-4 py-3 text-sm" style="color: #000000; border-bottom: 1px solid #f66;">{{ $manager->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 text-sm" style="border-bottom: 1px solid #f66;">
                            <span class="px-2 py-1 rounded text-xs font-semibold" style="background-color: #f66; color: #ffffff;">Rejected</span>
                        </td>
                        <td class="px-4 py-3 text-sm" style="border-bottom: 1px solid #f66;">
                            <form method="POST" action="{{ route('admin.managers.approve', $manager) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded text-sm hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">Approve</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden mobile-container px-4 py-3 space-y-3">
            @foreach($rejectedManagers as $index => $manager)
            <div class="mobile-card animate-fade-in-up" style="animation-delay: {{ $index * 0.03 }}s;">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="mobile-title mb-1.5" style="color: #000000;">{{ $manager->name }}</h4>
                        <p class="mobile-text mb-2" style="color: #666;">{{ $manager->email }}</p>
                        <p class="mobile-subtitle mb-2">Registered: {{ $manager->created_at->format('d M Y, h:i A') }}</p>
                        <span class="mobile-badge" style="background-color: #f66; color: #ffffff;">Rejected</span>
                    </div>
                </div>
                
                <div class="pt-3">
                    <form method="POST" action="{{ route('admin.managers.approve', $manager) }}">
                        @csrf
                        <button type="submit" class="w-full mobile-btn text-center" style="background-color: #6bc94f; color: #ffffff;">Approve</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $rejectedManagers->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

