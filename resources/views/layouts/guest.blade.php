<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dikerjain') }}</title>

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
        <div class="relative flex min-h-screen flex-col justify-between px-gutter-md py-gutter-lg md:px-gutter-xl md:py-gutter-xl">
            <header class="mx-auto flex w-full max-w-5xl items-center justify-end">
                <x-theme-toggle variant="pill" />
            </header>

            <main class="mx-auto my-auto flex w-full max-w-[448px] flex-col items-center gap-gutter-lg py-gutter-lg">
                <a href="/" class="inline-flex items-center gap-gutter-sm rounded-full px-gutter-sm py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:focus-visible:ring-dark-primary">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-lg bg-light-primary text-light-on-primary shadow-sm dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </span>
                    <span class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">
                        {{ config('app.name', 'Dikerjain') }}
                    </span>
                </a>

                <div class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg shadow-sm dark:border-dark-outline-variant dark:bg-dark-surface-container">
                    {{ $slot }}
                </div>
            </main>

            <footer class="mx-auto w-full max-w-5xl text-center">
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Ada tugas? ya dikerjain.
                </p>
            </footer>
        </div>
    </body>
</html>
