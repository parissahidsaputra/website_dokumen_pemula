<x-guest-layout>
    <x-slot name="title">Sign in</x-slot>

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-[24px] font-normal text-[#202124] mb-2">Sign in</h1>
        <p class="text-[16px] text-[#202124]">Continue to RizzDocs</p>
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="bg-[#e6f4ea] text-[#137333] px-4 py-2 rounded mb-6 text-[14px]">
            {{ session('status') }}
        </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="input-field"
                placeholder="Email or phone"
                @if($errors->has('email')) style="border-color:#ea4335;" @endif
            >
            @error('email')
                <p class="mt-1 flex items-center gap-1 text-[12px] text-[#ea4335]">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-2">
            <div x-data="{ show: false }" class="relative">
                <input
                    id="password"
                    :type="show ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="input-field pr-10"
                    placeholder="Enter your password"
                    @if($errors->has('password')) style="border-color:#ea4335;" @endif
                >
                <button type="button" @click="show = !show" class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-[#5f6368] focus:outline-none hover:bg-[#f1f3f4] rounded-full">
                    <svg x-show="!show" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg x-show="show" x-cloak width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1 flex items-center gap-1 text-[12px] text-[#ea4335]">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="mb-10 text-[14px]">
            <label class="flex items-center gap-2 cursor-pointer text-[#202124] mb-2">
                <input type="checkbox" name="remember" class="w-4 h-4 text-[#1a73e8] border-[#dadce0] rounded rounded-sm focus:ring-[#1a73e8]">
                Show password (Remember me)
            </label>
        </div>

        <div class="mb-10">
            <p class="text-[14px] text-[#5f6368]">Not your computer? Use Guest mode to sign in privately.</p>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[14px] text-[#1a73e8] font-medium hover:bg-[#f8fafd] rounded px-1 -ml-1">Forgot password?</a>
            @endif
        </div>

        <!-- Submit & Register Buttons -->
        <div class="flex items-center justify-between">
            <a href="{{ route('register') }}" class="text-[#1a73e8] font-medium hover:bg-[#f8fafd] px-2 py-2 rounded text-[14px] transition-colors -ml-2">
                Create account
            </a>
            <button type="submit" class="btn-primary" :disabled="loading">
                <span x-show="!loading">Next</span>
                <span x-show="loading" x-cloak class="flex items-center gap-2">
                    <span class="spinner border-[#ffffff50] border-t-white w-4 h-4"></span>
                </span>
            </button>
        </div>
    </form>
</x-guest-layout>
