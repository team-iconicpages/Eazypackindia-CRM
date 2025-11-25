<x-guest-layout>
    <div class="space-y-6">
        <div>
            <h2 class="text-center text-3xl font-extrabold font-amaranth" style="color: #000000;">
                Sign in to your account
            </h2>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email or Phone -->
            <div>
                <x-input-label for="email_or_phone" :value="__('Email or Phone Number')" />
                <x-text-input id="email_or_phone" class="block mt-1 w-full" type="text" name="email_or_phone" :value="old('email_or_phone')" required autofocus autocomplete="username" placeholder="Enter email or phone number" />
                <p class="mt-1 text-xs" style="color: #666;">You can login with either email or phone number</p>
                <x-input-error :messages="$errors->get('email_or_phone')" class="mt-2" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-password-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded" name="remember" style="accent-color: #6bc94f;">
                    <span class="ms-2 text-sm" style="color: #000000;">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-4">
                <div>
                    @if (Route::has('register'))
                        <a class="underline text-sm hover:opacity-80 rounded-md focus:outline-none" style="color: #6bc94f;" href="{{ route('register') }}">
                            {{ __('Create an account') }}
                        </a>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm hover:opacity-80 rounded-md focus:outline-none" style="color: #6bc94f;" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <x-primary-button class="ms-3">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </div>
        </form>

    </div>
</x-guest-layout>
