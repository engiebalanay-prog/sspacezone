<x-guest-layout>

    <h2 class="text-3xl font-bold text-center mb-6" style="color:#047857;">
        Sign up to EG SPACE ZONE
    </h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-base font-semibold mb-1" style="color:#047857;">Name</label>
            <input id="name" type="text" name="name"
                value="{{ old('name') }}"
                required autofocus autocomplete="name"
                class="block w-full rounded-md border border-green-700 px-4 py-2 text-gray-900 focus:ring-green-400 focus:border-green-400"
                style="background:#fff;" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-base font-semibold mb-1" style="color:#047857;">Email</label>
            <input id="email" type="email" name="email"
                value="{{ old('email') }}"
                required autocomplete="username"
                class="block w-full rounded-md border border-green-700 px-4 py-2 text-gray-900 focus:ring-green-400 focus:border-green-400"
                style="background:#fff;" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-base font-semibold mb-1" style="color:#047857;">Password</label>
            <input id="password" type="password" name="password"
                required autocomplete="new-password"
                class="block w-full rounded-md border border-green-700 px-4 py-2 text-gray-900 focus:ring-green-400 focus:border-green-400"
                style="background:#fff;" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-base font-semibold mb-1" style="color:#047857;">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                required autocomplete="new-password"
                class="block w-full rounded-md border border-green-700 px-4 py-2 text-gray-900 focus:ring-green-400 focus:border-green-400"
                style="background:#fff;" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600" />
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="text-sm underline transition" style="color:#047857;">
                Already registered?
            </a>
            <button type="submit" class="px-6 py-2 font-bold rounded-full shadow transition" style="background:#047857; color:white;">
                Register
            </button>
        </div>

    </form>

</x-guest-layout>
