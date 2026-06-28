<nav x-data="{ open: false }" class="bg-white border-b border-[#dadce0] sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-[64px]">
            <div class="flex items-center gap-4">
                <!-- Hamburger -->
                <div class="flex items-center sm:hidden mr-2">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-full text-[#5f6368] hover:bg-[#f1f3f4] focus:outline-none transition-colors">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group" style="text-decoration:none;">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M23.5 4H10C8.9 4 8 4.9 8 6V34C8 35.1 8.89 36 9.99 36H30C31.1 36 32 35.1 32 34V12.5L23.5 4Z" fill="#4285F4"/>
                        <path d="M23.5 4V12.5H32L23.5 4Z" fill="#1565C0"/>
                        <path d="M25.5 24H14.5V22H25.5V24ZM25.5 28H14.5V26H25.5V28ZM19.5 20H14.5V18H19.5V20Z" fill="white"/>
                    </svg>
                    <span class="text-[22px] text-[#5f6368] font-normal tracking-tight">Docs</span>
                </a>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center p-1 rounded-full hover:bg-[#f1f3f4] transition-colors focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-[#1a73e8] flex items-center justify-center text-white text-[13px] font-medium border border-transparent hover:border-white hover:ring-2 hover:ring-[#e8eaed]">
                                {{ Auth::user()->initials }}
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-[#dadce0]">
                            <p class="text-[14px] font-medium text-[#202124] truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[12px] text-[#5f6368] truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="py-1">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                {{ __('Profile') }}
                            </a>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-red-600 hover:text-red-700">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    {{ __('Sign out') }}
                                </button>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b border-[#dadce0]">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-[14px] font-medium {{ request()->routeIs('dashboard') ? 'text-[#1a73e8] bg-[#e8f0fe]' : 'text-[#3c4043] hover:bg-[#f1f3f4]' }}">
                {{ __('Dashboard') }}
            </a>
        </div>

        <div class="pt-4 pb-1 border-t border-[#dadce0]">
            <div class="px-4 mb-3">
                <div class="font-medium text-[14px] text-[#202124]">{{ Auth::user()->name }}</div>
                <div class="text-[12px] text-[#5f6368]">{{ Auth::user()->email }}</div>
            </div>
            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-[14px] text-[#3c4043] hover:bg-[#f1f3f4]">
                    {{ __('Profile') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-[14px] text-[#3c4043] hover:bg-[#f1f3f4]">
                        {{ __('Sign out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
