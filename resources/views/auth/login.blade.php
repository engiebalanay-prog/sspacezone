<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-2xl font-bold text-center mb-6" style="color:#047857;">Sign in to EG SPACE ZONE</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-base font-semibold mb-1" style="color:#047857;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="block w-full rounded-md border border-green-700 px-4 py-2 text-gray-900 focus:ring-green-400 focus:border-green-400"
                style="background:#fff;" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-base font-semibold mb-1" style="color:#047857;">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="block w-full rounded-md border border-green-700 px-4 py-2 text-gray-900 focus:ring-green-400 focus:border-green-400"
                style="background:#fff;" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
        </div>

        <!-- Remember Me -->
        <div class="block mb-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-green-700 text-green-700 shadow-sm focus:ring-green-400" name="remember">
                <span class="ms-2 text-sm" style="color:#047857;">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-start mt-4">
            <button type="submit" class="px-6 py-2 font-bold rounded-full shadow transition" style="background:#047857; color:white;">
                Log in
            </button>
            @if (Route::has('password.request'))
                <a class="ms-4 underline text-sm" style="color:#047857;" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>
        
        <div class="mt-6 text-center">
            <p class="text-sm" style="color:#047857;">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-bold" style="color:#047857;">Sign up</a>
            </p>
        </div>
    </form>
</x-guest-layout>