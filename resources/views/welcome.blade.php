<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RizzDocs — Build your best ideas together</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <style>
            body { font-family: 'Roboto', Arial, sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-white text-[#202124] antialiased">
        
        <!-- Navigation -->
        <nav class="absolute top-0 w-full z-50 bg-white border-b border-[#dadce0]">
            <div class="max-w-[1280px] mx-auto px-6 h-[64px] flex items-center justify-between">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group" style="text-decoration:none;">
                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#3B82F6,#2563EB);border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(59,130,246,0.25);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <line x1="10" y1="9" x2="8" y2="9"/>
                        </svg>
                    </div>
                    <span class="text-[22px] text-[#5f6368] font-normal tracking-tight">RizzDocs</span>
                </a>

                @if (Route::has('login'))
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary">
                                Go to Docs
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-[14px] font-medium text-[#1a73e8] hover:bg-[#f8fafd] px-4 py-2 rounded-md transition-colors">
                                Sign in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-primary">
                                    Try RizzDocs
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="pt-[140px] pb-[80px] flex items-center justify-center min-h-screen">
            <div class="max-w-[1000px] mx-auto px-6 text-center">
                <h1 class="text-[56px] font-normal tracking-tight text-[#202124] leading-[1.2] mb-6">
                    Build your best ideas together, in RizzDocs
                </h1>
                <p class="text-[20px] text-[#5f6368] mb-10 max-w-[800px] mx-auto leading-relaxed">
                    Create and collaborate on online documents in real-time and from any device.
                </p>
                <div class="flex items-center justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary px-8 py-3 text-[16px]">
                            Go to Docs
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary px-8 py-3 text-[16px]">
                            Try RizzDocs for Work
                        </a>
                        <a href="{{ route('login') }}" class="btn-outline px-8 py-3 text-[16px]">
                            Go to Docs
                        </a>
                    @endauth
                </div>

                <div class="mt-[80px] rounded-lg border border-[#dadce0] shadow-xl overflow-hidden max-w-[900px] mx-auto bg-[#f8f9fa] flex flex-col items-center pt-8">
                    <div class="w-[70%] bg-white border border-[#dadce0] h-[300px] shadow-sm rounded-t-sm p-8 text-left">
                        <div class="w-1/2 h-6 bg-[#f1f3f4] rounded mb-6"></div>
                        <div class="w-full h-3 bg-[#f1f3f4] rounded mb-3"></div>
                        <div class="w-[90%] h-3 bg-[#f1f3f4] rounded mb-3"></div>
                        <div class="w-[80%] h-3 bg-[#f1f3f4] rounded mb-8"></div>
                        
                        <div class="w-1/3 h-5 bg-[#f1f3f4] rounded mb-4"></div>
                        <div class="w-full h-3 bg-[#f1f3f4] rounded mb-3"></div>
                        <div class="w-full h-3 bg-[#f1f3f4] rounded mb-3"></div>
                        <div class="w-[60%] h-3 bg-[#f1f3f4] rounded"></div>
                    </div>
                </div>
            </div>
        </main>

    </body>
</html>
