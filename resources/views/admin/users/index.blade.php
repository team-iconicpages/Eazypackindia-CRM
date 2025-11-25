@extends('layouts.dashboard')

@section('title', 'Users Management')
@section('page-title', 'Users Management')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Users Management</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage Managers and Employees</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
            + Add New User
        </a>
    </div>

    <div class="rounded-lg shadow overflow-hidden" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $user)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">{{ $user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $user->role === 'manager' ? '#6bc94f' : '#3b82f6' }}; color: #ffffff;">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="hover:opacity-80" style="color: #6bc94f;">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')" class="hover:opacity-80" style="color: #ef4444;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm" style="color: #000000;">No users found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t" style="border-color: #6bc94f;">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection

