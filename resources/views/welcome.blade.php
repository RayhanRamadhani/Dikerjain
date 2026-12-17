<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Dikerjain') }} — Ada tugas? ya dikerjain.</title>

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

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-light-background font-body text-light-on-background antialiased selection:bg-light-primary-container selection:text-light-on-primary-container dark:bg-dark-background dark:text-dark-on-background">
        <div class="flex min-h-screen flex-col">
            <!-- Top Navbar -->
            <header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface-container/95 backdrop-blur-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low/95">
                <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-gutter-md px-gutter-md md:px-gutter-lg">
                    <a href="{{ url('/') }}" class="flex items-center gap-gutter-sm rounded-full pr-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:focus-visible:ring-dark-primary">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-light-primary text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </span>
                        <span class="font-headline text-title-lg text-light-on-surface dark:text-dark-on-surface">Dikerjain</span>
                    </a>

                    <nav aria-label="Navigasi halaman awal" class="hidden items-center gap-gutter-lg md:flex">
                        <a href="#fitur" class="font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface">
                            Fitur
                        </a>
                        <a href="#cara-kerja" class="font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface">
                            Cara kerja
                        </a>
                    </nav>

                    <div class="flex items-center gap-gutter-sm">
                        <x-theme-toggle variant="icon" />

                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-light-primary px-gutter-lg py-2.5 font-label text-label-lg text-light-on-primary transition-opacity duration-state-change hover:opacity-95 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hidden items-center justify-center rounded-full px-gutter-md py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-low hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-on-surface sm:inline-flex">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-light-primary px-gutter-lg py-2.5 font-label text-label-lg text-light-on-primary transition-opacity duration-state-change hover:opacity-95 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="flex-1">
                <!-- Hero Section -->
                <section class="mx-auto max-w-6xl px-gutter-md py-section md:px-gutter-lg md:py-20">
                    <div class="grid grid-cols-1 items-center gap-gutter-xl lg:grid-cols-12">
                        <!-- Hero Copy -->
                        <div class="flex flex-col items-start gap-gutter-lg lg:col-span-6">
                            <span class="inline-flex items-center gap-gutter-xs rounded-full border border-light-secondary/20 bg-light-secondary-container px-gutter-md py-1.5 text-light-on-secondary-container dark:border-dark-secondary/30 dark:bg-dark-secondary-container/30 dark:text-dark-secondary">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">auto_awesome</span>
                                <span class="font-label text-label-md">Produktivitas personal dengan Asisten AI</span>
                            </span>

                            <h1 class="font-display text-display-lg-mobile text-light-on-surface dark:text-dark-on-surface md:text-display-lg">
                                Ada tugas? ya dikerjain.
                            </h1>

                            <p class="max-w-xl font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                Susun prioritas, pecah tugas jadi langkah kecil, dan tahu kapan waktunya fokus atau istirahat.
                            </p>

                            <div class="flex flex-wrap items-center gap-gutter-md pt-1">
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary px-gutter-xl py-3.5 font-label text-label-lg text-light-on-primary transition-opacity duration-state-change hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container dark:focus-visible:ring-dark-primary">
                                    <span>Mulai sekarang</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>

                                <a href="#cara-kerja" class="inline-flex items-center justify-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container px-gutter-lg py-3.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface dark:hover:bg-dark-surface-container-high dark:focus-visible:ring-dark-primary">
                                    Lihat cara kerja
                                </a>
                            </div>
                        </div>

                        <!-- Hero Visual Mockup (no gradients, glow only on Epic card) -->
                        <div class="flex flex-col gap-gutter-md lg:col-span-6">
                            <div class="rounded-xl border-2 border-light-secondary/50 bg-light-surface-container p-gutter-lg shadow-[0_0_28px_rgba(109,40,217,0.16)] dark:border-dark-secondary/50 dark:bg-dark-surface-container dark:shadow-[0_0_32px_rgba(196,181,253,0.14)]">
                                <div class="mb-gutter-md flex items-center justify-between gap-gutter-sm">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-light-error-container px-3 py-1 font-label text-label-sm text-light-on-error-container dark:bg-dark-error-container dark:text-dark-on-error-container">Q1 • Mendesak</span>
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container dark:bg-dark-secondary-container/40 dark:text-dark-secondary">Epic</span>
                                    </div>
                                    <span class="whitespace-nowrap font-mono text-mono-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Hari ini, 17:00</span>
                                </div>

                                <h2 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Finalisasi deck presentasi sprint</h2>
                                <p class="mb-gutter-md font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Pecah jadi 3 langkah kecil biar langsung kelar dalam 1 sesi fokus.</p>

                                <div class="mb-gutter-xs flex items-center justify-between gap-gutter-md">
                                    <span class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Progres subtugas</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface">2/3 selesai</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-high dark:bg-dark-surface-container-high">
                                    <div class="h-full w-2/3 rounded-full bg-light-secondary dark:bg-dark-secondary"></div>
                                </div>
                            </div>

                            <div class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-secondary-container text-light-secondary dark:bg-dark-secondary-container/40 dark:text-dark-secondary">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">smart_toy</span>
                                        </span>
                                        <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Asisten AI</span>
                                    </div>
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full bg-light-success-container px-3 py-1 font-label text-label-sm text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container">Siap fokus • 25m</span>
                                </div>

                                <div class="rounded-lg border border-light-outline-variant/60 bg-light-surface-container-low px-gutter-md py-3 dark:border-dark-outline-variant/60 dark:bg-dark-surface-container-low">
                                    <p class="font-body text-body-md text-light-on-surface dark:text-dark-on-surface">Energi kamu lagi bagus. Mulai dari slide ringkasan dulu 25 menit, lalu cek ulang angka metrik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section Fitur -->
                <section id="fitur" class="mx-auto max-w-6xl border-t border-light-outline-variant px-gutter-md py-section dark:border-dark-outline-variant md:px-gutter-lg">
                    <div class="mb-gutter-xl max-w-2xl">
                        <span class="mb-gutter-sm inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-primary dark:bg-dark-primary-container/25 dark:text-dark-primary">Fitur utama</span>
                        <h2 class="mb-gutter-xs font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Semua yang kamu butuhin untuk mulai</h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">Tenang, rapi, dan fokus ke langkah berikutnya.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2 lg:grid-cols-4">
                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-container text-light-primary dark:bg-dark-primary-container/25 dark:text-dark-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">grid_view</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Prioritas Eisenhower</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Tentukan mana yang penting dan mendesak, lalu fokus ke Q1.</p>
                            </div>
                        </article>

                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-secondary-container text-light-secondary dark:bg-dark-secondary-container/30 dark:text-dark-secondary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">auto_awesome</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Asisten AI</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Ceritakan tugas, dapatkan rencana dan subtugas dalam hitungan detik.</p>
                            </div>
                        </article>

                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">battery_charging_full</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Kondisi kerja</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Cek energi, stres, dan beban tugas untuk tahu kesiapan kerjamu.</p>
                            </div>
                        </article>

                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-tertiary-container text-light-on-tertiary-container dark:bg-dark-tertiary-container dark:text-dark-on-tertiary-container">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">timer</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Stopwatch fokus</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Dapatkan saran durasi sesi dan notifikasi saat target tercapai.</p>
                            </div>
                        </article>
                    </div>
                </section>

                <!-- Section Cara Kerja -->
                <section id="cara-kerja" class="mx-auto max-w-6xl border-t border-light-outline-variant px-gutter-md py-section dark:border-dark-outline-variant md:px-gutter-lg">
                    <div class="mb-gutter-xl max-w-2xl">
                        <span class="mb-gutter-sm inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-primary dark:bg-dark-primary-container/25 dark:text-dark-primary">Cara kerja</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Tiga langkah simpel biar tugas cepat jalan</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                        <div class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-light-primary font-mono text-mono-md text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">01</span>
                            <div>
                                <h3 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Tulis tugasmu</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Catat manual atau ceritakan langsung lewat Asisten AI.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-light-secondary font-mono text-mono-md text-light-on-secondary dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">02</span>
                            <div>
                                <h3 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Susun prioritas</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Pilih kuadran Eisenhower atau terima rencana otomatis dari AI.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-light-primary font-mono text-mono-md text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">03</span>
                            <div>
                                <h3 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Kerjakan dengan fokus</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Centang subtugas satu per satu dan mulai stopwatch fokusmu.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Closing CTA -->
                <section class="mx-auto max-w-6xl px-gutter-md py-section md:px-gutter-lg">
                    <div class="flex flex-col items-center gap-gutter-md rounded-2xl border border-light-outline-variant bg-light-surface-container p-gutter-xl text-center dark:border-dark-outline-variant dark:bg-dark-surface-container md:p-12">
                        <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Mulai dari satu tugas hari ini.</h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">Gratis, cepat, dan tanpa ribet.</p>
                        <a href="{{ route('register') }}" class="mt-gutter-sm inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary px-gutter-xl py-3.5 font-label text-label-lg text-light-on-primary transition-opacity duration-state-change hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container dark:focus-visible:ring-dark-primary">
                            Daftar sekarang
                        </a>
                    </div>
                </section>
            </main>

            <!-- Footer -->
            <footer class="border-t border-light-outline-variant px-gutter-md py-gutter-xl dark:border-dark-outline-variant md:px-gutter-lg">
                <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-gutter-md sm:flex-row">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-light-primary text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </span>
                        <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Dikerjain</span>
                        <span class="ml-2 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Ada tugas? ya dikerjain.</span>
                    </div>

                    <div class="flex items-center gap-gutter-md">
                        <a href="{{ route('login') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface">Masuk</a>
                        <a href="{{ route('register') }}" class="font-label text-label-md text-light-primary hover:underline dark:text-dark-primary">Daftar</a>
                        <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">© {{ date('Y') }} Dikerjain</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
