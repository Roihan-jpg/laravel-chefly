<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Chefly') }} — @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#F4623A' }
                }
            }
        }
    </script>
    <style>
        .bottom-nav { padding-bottom: env(safe-area-inset-bottom); }
        .content-area { padding-bottom: 80px; }
    </style>
</head>
<body class="bg-gray-50 max-w-md mx-auto min-h-screen relative">

    {{-- Main Content --}}
    <div class="content-area">
        @yield('content')
    </div>

    {{-- Bottom Navigation --}}
    <nav class="bottom-nav fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md
                bg-white border-t border-gray-100 flex justify-around items-center py-3 z-50">

        <a href="{{ route('home') }}"
           class="flex flex-col items-center {{ request()->routeIs('home') ? 'text-primary' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            <span class="text-xs mt-1">Home</span>
        </a>

        <a href="{{ route('search') }}"
           class="flex flex-col items-center {{ request()->routeIs('search') ? 'text-primary' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <span class="text-xs mt-1">Search</span>
        </a>

        <a href="{{ route('watchlist') }}"
           class="flex flex-col items-center {{ request()->routeIs('watchlist') ? 'text-primary' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
            <span class="text-xs mt-1">Watchlist</span>
        </a>

        <a href="{{ route('profile') }}"
            class="flex flex-col items-center {{ request()->routeIs('profile') ? 'text-primary' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span class="text-xs mt-1">Profile</span>
        </a>
    </nav>

</body>
</html>