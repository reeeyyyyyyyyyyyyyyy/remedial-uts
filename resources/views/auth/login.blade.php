<x-guest-layout>
    {{-- Sistem Remedial UTS Heading --}}
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-indigo-600">Sistem Remedial UTS</h1>
        <p class="text-sm text-gray-500 mt-1">Manajemen Barang dengan RBAC</p>
    </div>

    {{-- Alert Box --}}
    <div class="mb-4 bg-indigo-100 border-l-4 border-indigo-500 text-indigo-700 p-4 rounded" role="alert">
        <p class="font-medium">Selamat Datang!</p>
        <p class="text-sm">Silakan login untuk mengakses sistem.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    {{-- Demo Credentials Info --}}
    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <p class="text-xs font-medium text-gray-600 mb-2">Akun Demo:</p>
        <div class="text-xs text-gray-500 space-y-1">
            <p><strong>Admin:</strong> admin@toko.com / password</p>
            <p><strong>User:</strong> user@toko.com / password</p>
        </div>
    </div>
</x-guest-layout>
