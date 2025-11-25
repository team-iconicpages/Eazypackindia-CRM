@extends('layouts.dashboard')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PATCH')

            <div class="space-y-4">
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="role" :value="__('Role')" />
                    <select id="role" name="role" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                        <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="employee" {{ old('role', $user->role) == 'employee' ? 'selected' : '' }}>Employee</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('New Password (leave blank to keep current)')" />
                    <x-password-input id="password" class="block mt-1 w-full" type="password" name="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                    <x-password-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</a>
                <x-primary-button>Update User</x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection

