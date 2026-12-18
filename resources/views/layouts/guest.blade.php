<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dikerjain') }}</title>
        <link rel="icon" type="image/webp" href="{{ asset('images/mascots/biawak_helmet_portrait.webp') }}?v={{ filemtime(public_path('images/mascots/biawak_helmet_portrait.webp')) }}">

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
        <div class="relative flex min-h-screen flex-col px-gutter-md py-gutter-lg md:px-gutter-xl md:py-gutter-xl">
            <header class="mx-auto flex w-full max-w-6xl items-center {{ isset($showcase) ? 'justify-between' : 'justify-end' }}">
                @isset($showcase)
                    <a href="/" aria-label="Dikerjain" class="flex items-center gap-gutter-sm rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:focus-visible:ring-dark-primary">
                        <span class="inline-flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-light-primary-container/70 ring-1 ring-light-primary/20 dark:bg-dark-primary-container/50 dark:ring-dark-primary/30">
                            <x-mascot name="biawak_helmet_portrait" alt="Logo Dikerjain" class="h-8 w-8 object-contain" width="458" height="480" priority />
                        </span>
                        <span class="font-headline text-title-lg text-light-on-surface dark:text-dark-on-surface">Dikerjain</span>
                    </a>
                @endisset

                <x-theme-toggle variant="pill" />
            </header>

            @isset($showcase)
                <main class="mx-auto grid w-full max-w-6xl flex-1 items-center gap-gutter-xl py-gutter-lg lg:grid-cols-12 lg:content-center">
                    <section class="hidden lg:col-span-7 lg:block lg:self-stretch">
                        {{ $showcase }}
                    </section>

                    <section class="mx-auto w-full max-w-[448px] lg:col-span-5 lg:ml-auto lg:self-stretch">
                        <div class="flex h-full w-full flex-col justify-center rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg shadow-sm dark:border-dark-outline-variant dark:bg-dark-surface-container lg:min-h-[599px]">
                            {{ $slot }}
                        </div>
                    </section>
                </main>
            @else
                <main class="mx-auto my-auto flex w-full max-w-[448px] flex-col items-center gap-gutter-lg py-gutter-lg">
                    <a href="/" aria-label="Dikerjain" class="inline-flex items-center justify-center rounded-2xl p-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:focus-visible:ring-dark-primary">
                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-light-primary-container/80 text-light-primary ring-1 ring-light-primary/25 shadow-sm dark:bg-dark-primary-container/40 dark:text-dark-primary dark:ring-dark-primary/30">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </span>
                    </a>

                    <div class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg shadow-sm dark:border-dark-outline-variant dark:bg-dark-surface-container">
                        {{ $slot }}
                    </div>
                </main>
            @endisset

            <footer class="mx-auto w-full max-w-6xl text-center">
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Ada tugas? ya dikerjain.
                </p>
            </footer>
        </div>
    </body>
</html>
