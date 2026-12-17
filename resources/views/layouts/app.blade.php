<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dikerjain') }}</title>
        <link rel="icon" type="image/webp" href="{{ asset('images/mascots/biawak_helmet_portrait.webp') }}">

        <script>
            (function () {
                try {
                    const saved = localStorage.getItem('theme') || localStorage.getItem('dikerjain_theme');
                    if (saved === 'light') {
                        document.documentElement.classList.remove('dark');
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-light-background font-body text-light-on-background antialiased selection:bg-light-primary-container selection:text-light-on-primary-container dark:bg-dark-background dark:text-dark-on-background">
        <div
            x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
            @keydown.escape.window="sidebarOpen = false"
            class="flex min-h-screen flex-col"
        >
            @include('layouts.navigation')

            <div class="relative flex flex-1">
                <!-- Mobile backdrop -->
                <div
                    x-show="sidebarOpen"
                    x-transition.opacity
                    @click="sidebarOpen = false"
                    class="fixed inset-0 z-20 bg-light-surface-dim/60 backdrop-blur-sm dark:bg-dark-surface-dim/70 lg:hidden"
                    x-cloak
                ></div>

                @include('layouts.sidebar')

                <div class="min-w-0 flex-1">
                    @auth
                        @include('layouts._active-timer-bar')
                    @endauth

                    @isset($header)
                        <div class="mx-auto max-w-7xl px-gutter-md pt-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
                            {{ $header }}
                        </div>
                    @endisset

                    <main class="min-w-0 flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
