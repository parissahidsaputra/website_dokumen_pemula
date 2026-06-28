<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="RizzDocs — Collaborative Document Editor">

    <title>{{ isset($title) ? $title . ' - RizzDocs' : 'RizzDocs' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col items-center justify-center bg-white sm:bg-[#f0f2f5] p-0 sm:p-6 text-[#202124]">

    <!-- Auth Card Container -->
    <div class="w-full max-w-[450px] bg-white sm:border border-[#dadce0] sm:rounded-lg sm:p-10 p-6 sm:shadow-sm">

        <!-- Logo -->
        <div class="text-center mb-4 flex justify-center">
            <div style="width:48px;height:48px;background:linear-gradient(135deg,#3B82F6,#2563EB);border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(59,130,246,0.25);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <line x1="10" y1="9" x2="8" y2="9"/>
                </svg>
            </div>
        </div>

        {{ $slot }}

    </div>
    
    <!-- Footer links -->
    <div class="mt-4 flex gap-6 text-[12px] text-[#5f6368]">
        <a href="#" class="hover:bg-[#f1f3f4] px-2 py-1 rounded">Help</a>
        <a href="#" class="hover:bg-[#f1f3f4] px-2 py-1 rounded">Privacy</a>
        <a href="#" class="hover:bg-[#f1f3f4] px-2 py-1 rounded">Terms</a>
    </div>
</body>
</html>
