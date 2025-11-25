<x-guest-layout>
    <div class="space-y-6">
        <div>
            <h2 class="text-center text-3xl font-extrabold font-amaranth" style="color: #000000;">
                Create your account
            </h2>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email or Phone -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email or Phone Number')" />
                <x-text-input id="email" class="block mt-1 w-full" type="text" name="email_or_phone" :value="old('email_or_phone')" autocomplete="username" placeholder="Enter email or phone number" />
                <p class="mt-1 text-xs" style="color: #666;">You can register with either email or phone number (at least one is required)</p>
                <x-input-error :messages="$errors->get('email_or_phone')" class="mt-2" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-password-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-password-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Role Selection -->
            <div class="mt-4">
                <x-input-label :value="__('Register As')" />
                <div class="mt-2 space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="role" value="employee" class="form-radio" style="accent-color: #6bc94f;" {{ old('role', 'employee') == 'employee' ? 'checked' : '' }} required>
                        <span class="ms-2 text-sm" style="color: #000000;">Employee</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="role" value="manager" class="form-radio" style="accent-color: #6bc94f;" {{ old('role') == 'manager' ? 'checked' : '' }} required>
                        <span class="ms-2 text-sm" style="color: #000000;">Manager</span>
                    </label>
                </div>
                <p class="mt-1 text-xs" style="color: #666;">Note: Admin registration is not available. Please contact your administrator.</p>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm hover:opacity-80 rounded-md focus:outline-none" style="color: #6bc94f;" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button class="ms-4">
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
