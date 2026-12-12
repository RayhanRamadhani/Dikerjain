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
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-8">
            <!-- Theme toggle -->
            <div class="absolute end-4 top-4">
                <x-theme-toggle />
            </div>

            <a href="/" class="flex items-center gap-3">
                <x-application-logo class="h-12 w-12 fill-current text-indigo-600 dark:text-indigo-400" />
                <span class="text-xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">
                    {{ config('app.name', 'Dikerjain') }}
                </span>
            </a>

            <div class="mt-6 w-full overflow-hidden border border-gray-200 bg-white px-6 py-6 shadow-xl sm:max-w-md sm:rounded-2xl dark:border-white/10 dark:bg-gray-900">
                {{ $slot }}
            </div>

            <p class="mt-6 text-sm text-gray-500">Ada tugas? ya dikerjain.</p>
        </div>
    </body>
</html>
