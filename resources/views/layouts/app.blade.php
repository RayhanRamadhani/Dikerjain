<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dikerjain') }}</title>

        <script>
            if (localStorage.getItem('theme') === 'light') {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 font-sans text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
        <div
            x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
            @keydown.escape.window="sidebarOpen = false"
            class="min-h-screen"
        >
            @include('layouts.navigation')
            @include('layouts.sidebar')

            <!-- Backdrop (mobile) -->
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 z-20 bg-gray-900/50 backdrop-blur-sm lg:hidden"
                x-cloak
            ></div>

            <div
                :class="sidebarOpen ? 'lg:pl-64' : 'lg:pl-0'"
                class="flex min-h-screen flex-col pt-16 transition-[padding] duration-200 ease-in-out"
            >
                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-gray-200 bg-white dark:border-white/10 dark:bg-gray-900/50">
                        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
