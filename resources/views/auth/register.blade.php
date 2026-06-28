<x-guest-layout>
    <x-slot name="title">Create your RizzDocs Account</x-slot>

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-[24px] font-normal text-[#202124] mb-2">Create your RizzDocs Account</h1>
        <p class="text-[16px] text-[#202124]">Continue to RizzDocs</p>
    </div>

    <!-- Register Form -->
    <form method="POST" action="{{ route('register') }}" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                class="input-field"
                placeholder="Name"
                @if($errors->has('name')) style="border-color:#ea4335;" @endif
            >
            @error('name')
                <p class="mt-1 flex items-center gap-1 text-[12px] text-[#ea4335]">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                class="input-field"
                placeholder="Email address"
                @if($errors->has('email')) style="border-color:#ea4335;" @endif
            >
            <p class="mt-1 text-[12px] text-[#5f6368] ml-1">You can use any email address.</p>
            @error('email')
                <p class="mt-1 flex items-center gap-1 text-[12px] text-[#ea4335]">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="flex gap-4 mb-2">
            <!-- Password -->
            <div class="w-1/2 relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="input-field"
                    placeholder="Password"
                    @if($errors->has('password')) style="border-color:#ea4335;" @endif
                >
            </div>
            <!-- Confirm Password -->
            <div class="w-1/2 relative">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="input-field"
                    placeholder="Confirm"
                    @if($errors->has('password_confirmation')) style="border-color:#ea4335;" @endif
                >
            </div>
        </div>
        <p class="mt-1 text-[12px] text-[#5f6368] ml-1 mb-8">Use 8 or more characters with a mix of letters, numbers & symbols</p>
        
        @error('password')
            <p class="mt-1 flex items-center gap-1 text-[12px] text-[#ea4335] mb-4">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $message }}
            </p>
        @enderror

        <!-- Submit & Login Buttons -->
        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('login') }}" class="text-[#1a73e8] font-medium hover:bg-[#f8fafd] px-2 py-2 rounded text-[14px] transition-colors -ml-2">
                Sign in instead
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
