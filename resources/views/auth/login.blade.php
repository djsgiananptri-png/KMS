<x-guest-layout>

<div class="w-[420px] bg-white p-10 rounded-xl shadow-lg">

    <!-- Title -->
    <h2 class="text-center text-xl font-bold text-slate-800 mb-6">
        KNOWLEDGE <br> MANAGEMENT SYSTEM
    </h2>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input 
                id="email" 
                class="block mt-1 w-full" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input 
                id="password" 
                class="block mt-1 w-full"
                type="password"
                name="password"
                required />
        </div>

        <!-- Remember Me -->
        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="rounded border-gray-300">
                <span class="ml-2 text-sm text-gray-600">
                    Remember me
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <button class="w-full bg-slate-800 text-white py-2 rounded-lg hover:bg-slate-900 transition">
            Log in
        </button>

    </form>

</div>

</x-guest-layout>