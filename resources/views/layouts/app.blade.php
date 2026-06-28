<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="RizzDocs — Real-Time Collaborative Document Editor">

    <title>{{ isset($title) ? $title . ' · RizzDocs' : 'RizzDocs — Real-Time Collaborative Documents' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    <!-- ── Navbar ──────────────────────────────────────────────────────────── -->
    @unless(isset($hideNav) && $hideNav)
    <nav class="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">

            <!-- Left: Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group transition-transform hover:scale-105" style="text-decoration:none;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#4F46E5,#3B82F6);border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(79,70,229,0.3);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <line x1="10" y1="9" x2="8" y2="9"/>
                    </svg>
                </div>
                <span style="font-size:20px;font-weight:800;color:#0F172A;letter-spacing:-0.03em;">RizzDocs</span>
            </a>

            <!-- Center: Search Bar -->
            <div class="relative flex-1 max-w-lg mx-12" x-data="searchBar()">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2" style="width:16px;height:16px;stroke:#9CA3AF;" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input
                        type="text"
                        placeholder="Search documents..."
                        class="input-field"
                        style="padding-left:36px;font-size:13.5px;"
                        x-model="query"
                        @input.debounce.300ms="doSearch"
                        @focus="open = true"
                        @click.outside="open = false"
                        @keydown.escape="open = false"
                    >
                </div>

                <!-- Search Results Dropdown -->
                <div class="search-results" x-show="open && results.length > 0" x-cloak>
                    <template x-for="doc in results" :key="doc.ulid">
                        <a :href="doc.url" class="search-result-item">
                            <div style="width:32px;height:32px;background:#EFF6FF;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <div>
                                <p x-text="doc.title" style="font-size:13.5px;font-weight:600;color:#111827;margin:0;"></p>
                                <p x-text="doc.last_activity_at" style="font-size:12px;color:#6B7280;margin:0;"></p>
                            </div>
                        </a>
                    </template>
                </div>

                <!-- No Results -->
                <div class="search-results" x-show="open && query.length > 1 && results.length === 0 && !loading" x-cloak>
                    <div style="padding:20px;text-align:center;color:#6B7280;font-size:13px;">
                        No documents found for "<span x-text="query"></span>"
                    </div>
                </div>
            </div>

            <!-- Right: Notifications + User Menu -->
            <div class="flex items-center gap-2">

                <!-- User Menu -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2.5 btn-ghost" style="padding:6px 10px 6px 6px;">
                        <div class="avatar avatar-sm" style="background:linear-gradient(135deg,#4F46E5,#3B82F6);box-shadow:0 2px 6px rgba(79,70,229,0.2);">
                            {{ auth()->user()->initials }}
                        </div>
                        <span style="font-size:14px;font-weight:600;color:#334155;max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ auth()->user()->name }}
                        </span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" :style="open ? 'transform:rotate(180deg)' : ''" style="transition:transform 0.2s;color:#94A3B8;">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" @click.outside="open=false" x-cloak
                         class="dropdown-menu absolute right-0 top-full mt-3 animate-fade-in"
                         style="min-width:220px;">
                        <div style="padding:16px 20px;border-bottom:1px solid #F1F5F9;background:rgba(248,250,252,0.5);">
                            <p style="font-size:14px;font-weight:700;color:#0F172A;margin:0;">{{ auth()->user()->name }}</p>
                            <p style="font-size:12.5px;color:#64748B;margin:0;margin-top:2px;">{{ auth()->user()->email }}</p>
                        </div>
                        <div style="padding:6px;">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                My Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item danger" style="width:100%;border:none;background:none;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </nav>
    @endunless

    <!-- ── Flash Messages ────────────────────────────────────────────────────── -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)" class="toast">
            <div class="flex items-center gap-3">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="toast" style="background:#EF4444;">
            {{ session('error') }}
        </div>
    @endif

    <!-- ── Main Content ──────────────────────────────────────────────────────── -->
    <main>
        {{ $slot }}
    </main>

    @stack('scripts')

    <script>
        function searchBar() {
            return {
                query: '',
                results: [],
                open: false,
                loading: false,
                async doSearch() {
                    if (this.query.length < 2) {
                        this.results = [];
                        return;
                    }
                    this.loading = true;
                    try {
                        const res = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await res.json();
                        this.results = data.results;
                        this.open = true;
                    } catch (e) {
                        this.results = [];
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>
