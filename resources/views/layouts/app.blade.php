<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FridgeChef') — FridgeChef</title>

    <!-- Tailwind via Vite (or CDN fallback for dev without build step) -->
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col">

    <!-- Navigation -->
    <nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-sage-100 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-sage-600 rounded-xl flex items-center justify-center text-white text-lg
                                group-hover:bg-sage-700 transition-colors duration-200">🍽️</div>
                    <span class="font-display font-bold text-xl text-sage-900">FridgeChef</span>
                </a>

                <!-- Nav links -->
                <div class="flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        🏠 Home
                    </a>
                    <a href="{{ route('recipes.index') }}"
                       class="nav-link {{ request()->routeIs('recipes.*') ? 'active' : '' }}">
                        📖 Recipes
                    </a>
                    <a href="{{ route('game.index') }}"
                       class="nav-link {{ request()->routeIs('game.*') ? 'active' : '' }}">
                        🎮 Mini Game
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    @if(session('success'))
        <div id="flash-success" class="fixed top-20 right-4 z-50 bg-sage-600 text-white px-5 py-3 rounded-xl shadow-lg
             flex items-center gap-2 animate-slide-up">
            <span>✓</span> {{ session('success') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-success')?.remove(), 3500)</script>
    @endif
    @if(session('error'))
        <div id="flash-error" class="fixed top-20 right-4 z-50 bg-rust-500 text-white px-5 py-3 rounded-xl shadow-lg
             flex items-center gap-2 animate-slide-up">
            <span>✕</span> {{ session('error') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-error')?.remove(), 4000)</script>
    @endif

    <!-- Main content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-sage-900 text-sage-300 py-8 mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="text-2xl">🍽️</span>
                <div>
                    <p class="font-display font-semibold text-white">FridgeChef</p>
                    <p class="text-xs text-sage-400">Reduce waste, cook smarter</p>
                </div>
            </div>
            <div class="text-sm text-sage-400 text-center">
                Recipes powered by
                <a href="https://www.themealdb.com" class="text-sage-300 hover:text-white underline transition-colors">TheMealDB</a>
                · Built with Laravel & Tailwind CSS
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
