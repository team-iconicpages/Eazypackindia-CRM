<div class="overflow-x-auto">
    <table class="min-w-full divide-y" style="border: 1px solid #6bc94f;">
        <thead style="background: linear-gradient(135deg, rgba(107, 201, 79, 0.15) 0%, rgba(107, 201, 79, 0.08) 100%);">
            <tr>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Date & Time</th>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">User</th>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Role</th>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Action</th>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Description</th>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">Device</th>
                <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: #000000;">IP Address</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-opacity-20" style="background-color: #ffffff;">
            @forelse($logs as $log)
            <tr class="log-item">
                <td class="px-4 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium" style="color: #000000;">
                        {{ $log->created_at->format('d M Y') }}
                    </div>
                    <div class="text-xs" style="color: #666;">
                        {{ $log->created_at->format('h:i A') }}
                    </div>
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold" style="color: #000000;">
                        {{ $log->user_name ?? 'N/A' }}
                    </div>
                    @if($log->user)
                        <div class="text-xs" style="color: #666;">
                            {{ $log->user->email ?? '' }}
                        </div>
                    @endif
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 rounded text-xs font-semibold" style="background-color: {{ $log->user_role === 'manager' ? 'rgba(59, 130, 246, 0.1)' : 'rgba(107, 201, 79, 0.1)' }}; color: {{ $log->user_role === 'manager' ? '#3b82f6' : '#6bc94f' }};">
                        {{ ucfirst($log->user_role ?? 'N/A') }}
                    </span>
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 rounded text-xs font-medium" style="background-color: rgba(107, 201, 79, 0.1); color: #6bc94f;">
                        {{ ucwords(str_replace('_', ' ', $log->action)) }}
                    </span>
                </td>
                <td class="px-4 py-4">
                    <div class="text-sm" style="color: #000000;">
                        {{ $log->description }}
                    </div>
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-1">
                            @if($log->device_type === 'Mobile')
                                <svg class="w-4 h-4" style="color: #6bc94f;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            @elseif($log->device_type === 'Tablet')
                                <svg class="w-4 h-4" style="color: #3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            @elseif($log->device_type === 'Desktop')
                                <svg class="w-4 h-4" style="color: #8b5cf6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            @else
                                <svg class="w-4 h-4" style="color: #999;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                            <span class="text-xs font-medium" style="color: #000000;">
                                {{ $log->device_type }}
                            </span>
                        </div>
                        <div class="text-xs" style="color: #666;">
                            {{ $log->browser_name }}
                        </div>
                    </div>
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <div class="text-xs" style="color: #666;">
                        {{ $log->ip_address ?? 'N/A' }}
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <svg class="w-16 h-16" style="color: #ccc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-sm font-medium" style="color: #666;">No activity logs found.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

