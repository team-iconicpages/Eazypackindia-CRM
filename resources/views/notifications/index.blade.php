@extends('layouts.dashboard')

@section('title', 'All Notifications')
@section('page-title', 'All Notifications')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="mb-4 border px-4 py-3 rounded relative" role="alert" style="background-color: rgba(107, 201, 79, 0.1); border-color: #6bc94f; color: #000000;">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-4">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">
                All Notifications
                @if($unreadCount > 0)
                    <span class="ml-2 text-sm font-normal" style="color: #666;">
                        ({{ $unreadCount }} unread)
                    </span>
                @endif
            </h3>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>

        @if($notifications->count() > 0)
            <div class="divide-y" style="border-color: #6bc94f;">
                @foreach($notifications as $notification)
                    <div class="px-4 py-4 hover:opacity-80 transition-opacity {{ !$notification->is_read ? 'font-semibold' : '' }}" 
                         style="background-color: {{ $notification->is_read ? '#ffffff' : 'rgba(107, 201, 79, 0.05)' }};">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <p class="text-sm {{ !$notification->is_read ? 'font-semibold' : '' }}" style="color: #000000;">
                                        {{ $notification->title }}
                                    </p>
                                    @if(!$notification->is_read)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full whitespace-nowrap" style="background-color: #ef4444; color: #ffffff;">
                                            Unread
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs mt-1" style="color: #666;">{{ $notification->message }}</p>
                                <p class="text-xs mt-1" style="color: #999;">
                                    {{ $notification->created_at->diffForHumans() }}
                                    @if($notification->read_at)
                                        <span class="ml-2">• Read {{ $notification->read_at->diffForHumans() }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 sm:ml-4">
                                @if($notification->purchase_order_id)
                                    <a href="{{ url('/purchase-orders') }}/{{ $notification->purchase_order_id }}" 
                                       class="px-3 py-1 text-xs rounded-md hover:opacity-80" 
                                       style="background-color: #6bc94f; color: #ffffff;">
                                        View PO
                                    </a>
                                @endif
                                @if($notification->product_deletion_request_id)
                                    <a href="{{ url('/admin/product-deletions') }}" 
                                       class="px-3 py-1 text-xs rounded-md hover:opacity-80" 
                                       style="background-color: #6bc94f; color: #ffffff;">
                                        View Request
                                    </a>
                                @endif
                                @if(!$notification->is_read)
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 text-xs rounded-md hover:opacity-80" 
                                                style="background-color: #f3f4f6; color: #000000; border: 1px solid #d1d5db;">
                                            Mark as Read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="px-4 py-8 text-center">
                <p class="text-sm" style="color: #666;">No notifications found.</p>
            </div>
        @endif
    </div>
</div>
@endsection

