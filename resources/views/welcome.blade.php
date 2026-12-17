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
                        <a href="#kenalan" class="font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface">
                            Di dalam aplikasi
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

                            <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-sm pt-1 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                <span class="inline-flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
                                    Prioritas Eisenhower
                                </span>
                                <span class="inline-flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-title-md text-light-secondary dark:text-dark-secondary" aria-hidden="true">auto_awesome</span>
                                    Rencana dari AI
                                </span>
                                <span class="inline-flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-title-md text-light-tertiary dark:text-dark-tertiary" aria-hidden="true">timer</span>
                                    Sesi fokus
                                </span>
                            </div>
                        </div>

                        <!-- Hero Visual -->
                        <div class="flex flex-col gap-gutter-md lg:col-span-6">
                            <div class="flex items-end justify-end gap-gutter-sm">
                                <div class="mb-8 hidden flex-col items-end gap-gutter-xs sm:flex">
                                    <span class="inline-flex items-center gap-gutter-xs whitespace-nowrap rounded-full bg-light-success-container px-gutter-sm py-1 font-label text-label-sm text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                                        Rencana siap
                                    </span>
                                    <span class="inline-flex items-center gap-gutter-xs whitespace-nowrap rounded-full border border-light-outline-variant bg-light-surface-container px-gutter-sm py-1 font-mono text-mono-sm text-light-on-surface-variant dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface-variant">
                                        3 subtugas
                                    </span>
                                </div>

                                <div class="relative">
                                    <span class="absolute left-1/2 top-1/2 -z-10 h-40 w-40 -translate-x-1/2 -translate-y-1/2 rounded-full bg-light-secondary-container/80 blur-2xl dark:bg-dark-secondary-container/30" aria-hidden="true"></span>
                                    <x-mascot
                                        name="biawak_ruler"
                                        alt="Maskot biawak memegang penggaris"
                                        :priority="true"
                                        class="h-40 w-auto drop-shadow-[0_14px_28px_rgba(37,99,235,0.18)] sm:h-48 lg:h-56"
                                        width="440"
                                        height="480"
                                    />
                                </div>
                            </div>

                            <div class="relative z-10 -mt-4 rounded-xl border-2 border-light-secondary/50 bg-light-surface-container p-gutter-lg shadow-[0_0_28px_rgba(109,40,217,0.16)] dark:border-dark-secondary/50 dark:bg-dark-surface-container dark:shadow-[0_0_32px_rgba(196,181,253,0.14)]">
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
                                        <span class="inline-flex h-8 w-8 items-center justify-center overflow-hidden rounded-full bg-light-secondary-container dark:bg-dark-secondary-container/40">
                                            <x-mascot name="biawak_helmet" class="h-8 w-8 object-contain" width="458" height="480" />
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
                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:border-light-primary/40 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:hover:border-dark-primary/40">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-primary-container text-light-primary dark:bg-dark-primary-container/25 dark:text-dark-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">grid_view</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Prioritas Eisenhower</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Tentukan mana yang penting dan mendesak, lalu fokus ke Q1.</p>
                            </div>
                        </article>

                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:border-light-secondary/40 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:hover:border-dark-secondary/40">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-secondary-container text-light-secondary dark:bg-dark-secondary-container/30 dark:text-dark-secondary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">auto_awesome</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Asisten AI</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Ceritakan tugas, dapatkan rencana dan subtugas dalam hitungan detik.</p>
                            </div>
                        </article>

                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:border-light-success/40 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:hover:border-dark-success/40">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">battery_charging_full</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Kondisi kerja</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Cek energi, stres, dan beban tugas untuk tahu kesiapan kerjamu.</p>
                            </div>
                        </article>

                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:border-light-tertiary/40 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:hover:border-dark-tertiary/40">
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

                <!-- Section Showcase -->
                <section id="kenalan" class="mx-auto max-w-6xl border-t border-light-outline-variant px-gutter-md py-section dark:border-dark-outline-variant md:px-gutter-lg">
                    <div class="mb-gutter-xl max-w-2xl">
                        <span class="mb-gutter-sm inline-flex items-center rounded-full bg-light-secondary-container px-3 py-1 font-label text-label-sm text-light-on-secondary-container dark:bg-dark-secondary-container/30 dark:text-dark-secondary">Di dalam aplikasi</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Bukan cuma daftar tugas</h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">Semua bagian saling nyambung, dari rencana sampai sesi fokus.</p>
                    </div>

                    <div class="grid grid-cols-1 items-center gap-gutter-xl lg:grid-cols-12">
                        <div class="relative mx-auto w-full max-w-md pb-16 lg:col-span-6">
                            <div class="absolute inset-x-10 top-12 -z-10 h-56 rounded-full bg-light-success-container/70 blur-3xl dark:bg-dark-success-container/25" aria-hidden="true"></div>

                            <div class="relative flex justify-center">
                                <x-mascot
                                    name="biawak_task"
                                    alt="Maskot biawak memegang papan checklist"
                                    class="h-64 w-auto drop-shadow-[0_18px_36px_rgba(37,99,235,0.18)] sm:h-72"
                                    width="429"
                                    height="480"
                                />
                            </div>

                            <div class="absolute inset-x-4 bottom-0 flex flex-col gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-md shadow-[0_12px_30px_rgba(15,23,42,0.10)] dark:border-dark-outline-variant dark:bg-dark-surface-container dark:shadow-[0_12px_30px_rgba(0,0,0,0.35)] sm:inset-x-8">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Progres subtugas</span>
                                    <span class="font-mono text-mono-sm text-light-success dark:text-dark-success">2/3</span>
                                </div>

                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-light-surface-container-high dark:bg-dark-surface-container-high">
                                    <div class="h-full w-2/3 rounded-full bg-light-success dark:bg-dark-success"></div>
                                </div>

                                <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-surface dark:text-dark-on-surface">
                                    <span class="flex items-center gap-gutter-sm">
                                        <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
                                        Kumpulkan data
                                    </span>
                                    <span class="flex items-center gap-gutter-sm">
                                        <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
                                        Susun slide ringkasan
                                    </span>
                                    <span class="flex items-center gap-gutter-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">radio_button_unchecked</span>
                                        Review angka metrik
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col items-start gap-gutter-md lg:col-span-6">
                            <span class="inline-flex items-center gap-gutter-xs rounded-full bg-light-success-container px-gutter-md py-1.5 font-label text-label-md text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">checklist</span>
                                Eksekusi
                            </span>
                            <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Tugas besar jadi langkah kecil yang jelas.</h2>
                            <p class="font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">Pecah tugas jadi subtugas, centang satu per satu, dan lihat progresnya tanpa kehilangan arah.</p>

                            <ul class="flex flex-col gap-gutter-sm pt-1">
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="material-symbols-outlined mt-0.5 text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
                                    Subtugas dari rencana AI, siap dicentang.
                                </li>
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="material-symbols-outlined mt-0.5 text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
                                    Progres yang kelihatan di setiap tugas.
                                </li>
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="material-symbols-outlined mt-0.5 text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
                                    Fokus ke satu langkah, bukan seluruh gunung.
                                </li>
                            </ul>

                            <a href="{{ route('register') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary transition-colors duration-state-change hover:underline dark:text-dark-primary">
                                Coba sekarang
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-gutter-xl grid grid-cols-1 items-center gap-gutter-xl border-t border-light-outline-variant pt-gutter-xl dark:border-dark-outline-variant lg:grid-cols-12">
                        <div class="order-2 flex flex-col items-start gap-gutter-md lg:order-1 lg:col-span-6">
                            <span class="inline-flex items-center gap-gutter-xs rounded-full bg-light-tertiary-container px-gutter-md py-1.5 font-label text-label-md text-light-on-tertiary-container dark:bg-dark-tertiary-container dark:text-dark-on-tertiary-container">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">self_improvement</span>
                                Fokus
                            </span>
                            <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Fokus dan istirahat, dua-duanya penting.</h2>
                            <p class="font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">Cek energi dan stres, lalu mulai sesi fokus sesuai kondisi. Timer akan mengingatkan saat waktunya rehat.</p>

                            <ul class="flex flex-col gap-gutter-sm pt-1">
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="material-symbols-outlined mt-0.5 text-title-md text-light-tertiary dark:text-dark-tertiary" aria-hidden="true">check_circle</span>
                                    Skor kondisi kerja yang gampang dibaca.
                                </li>
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="material-symbols-outlined mt-0.5 text-title-md text-light-tertiary dark:text-dark-tertiary" aria-hidden="true">check_circle</span>
                                    Saran durasi fokus yang menyesuaikan energi.
                                </li>
                                <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="material-symbols-outlined mt-0.5 text-title-md text-light-tertiary dark:text-dark-tertiary" aria-hidden="true">check_circle</span>
                                    Pengingat istirahat biar nggak burnout.
                                </li>
                            </ul>
                        </div>

                        <div class="relative order-1 mx-auto w-full max-w-md lg:order-2 lg:col-span-6">
                            <div class="absolute inset-x-12 top-12 -z-10 h-56 rounded-full bg-light-tertiary-container/80 blur-3xl dark:bg-dark-tertiary-container/30" aria-hidden="true"></div>

                            <div class="relative flex justify-center">
                                <x-mascot
                                    name="biawak_helmet"
                                    alt="Maskot biawak memakai helm astronot"
                                    class="h-56 w-auto drop-shadow-[0_18px_36px_rgba(37,99,235,0.18)] sm:h-64"
                                    width="458"
                                    height="480"
                                />
                            </div>

                            <div class="absolute left-0 top-8 flex items-center gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container px-gutter-md py-2 shadow-[0_10px_24px_rgba(15,23,42,0.10)] dark:border-dark-outline-variant dark:bg-dark-surface-container dark:shadow-[0_10px_24px_rgba(0,0,0,0.35)]">
                                <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">battery_charging_full</span>
                                <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Energi 82%</span>
                            </div>

                            <div class="absolute bottom-10 right-0 flex items-center gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container px-gutter-md py-2 shadow-[0_10px_24px_rgba(15,23,42,0.10)] dark:border-dark-outline-variant dark:bg-dark-surface-container dark:shadow-[0_10px_24px_rgba(0,0,0,0.35)]">
                                <span class="material-symbols-outlined text-title-md text-light-tertiary dark:text-dark-tertiary" aria-hidden="true">timer</span>
                                <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Fokus 25m</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section Cara Kerja -->
                <section id="cara-kerja" class="mx-auto max-w-6xl border-t border-light-outline-variant px-gutter-md py-section dark:border-dark-outline-variant md:px-gutter-lg">
                    <div class="mb-gutter-xl max-w-2xl">
                        <span class="mb-gutter-sm inline-flex items-center rounded-full bg-light-primary-container px-3 py-1 font-label text-label-sm text-light-primary dark:bg-dark-primary-container/25 dark:text-dark-primary">Cara kerja</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Tiga langkah simpel biar tugas cepat jalan</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                        <div class="relative flex flex-col gap-gutter-md overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="absolute -right-2 -top-3 font-mono text-[72px] font-semibold leading-none text-light-surface-container-high dark:text-dark-surface-container-high" aria-hidden="true">01</span>
                            <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-light-primary font-mono text-mono-md text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">01</span>
                            <div class="relative">
                                <h3 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Tulis tugasmu</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Catat manual atau ceritakan langsung lewat Asisten AI.</p>
                            </div>
                        </div>

                        <div class="relative flex flex-col gap-gutter-md overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="absolute -right-2 -top-3 font-mono text-[72px] font-semibold leading-none text-light-surface-container-high dark:text-dark-surface-container-high" aria-hidden="true">02</span>
                            <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-light-secondary font-mono text-mono-md text-light-on-secondary dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">02</span>
                            <div class="relative">
                                <h3 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Susun prioritas</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Pilih kuadran Eisenhower atau terima rencana otomatis dari AI.</p>
                            </div>
                        </div>

                        <div class="relative flex flex-col gap-gutter-md overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <span class="absolute -right-2 -top-3 font-mono text-[72px] font-semibold leading-none text-light-surface-container-high dark:text-dark-surface-container-high" aria-hidden="true">03</span>
                            <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-light-primary font-mono text-mono-md text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">03</span>
                            <div class="relative">
                                <h3 class="mb-gutter-xs font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Kerjakan dengan fokus</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Centang subtugas satu per satu dan mulai stopwatch fokusmu.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Closing CTA -->
                <section class="mx-auto max-w-6xl px-gutter-md py-section md:px-gutter-lg">
                    <div class="overflow-hidden rounded-2xl border border-light-outline-variant bg-light-surface-container dark:border-dark-outline-variant dark:bg-dark-surface-container">
                        <div class="grid grid-cols-1 items-center gap-gutter-xl p-gutter-xl md:grid-cols-2 md:p-12">
                            <div class="flex flex-col items-start gap-gutter-md">
                                <span class="inline-flex items-center gap-gutter-xs rounded-full bg-light-primary-container px-gutter-md py-1.5 font-label text-label-md text-light-primary dark:bg-dark-primary-container/25 dark:text-dark-primary">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">rocket_launch</span>
                                    Mulai hari ini
                                </span>
                                <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Mulai dari satu tugas hari ini.</h2>
                                <p class="font-body text-body-lg text-light-on-surface-variant dark:text-dark-on-surface-variant">Gratis, cepat, dan tanpa ribet. Besok tinggal lanjutin langkah berikutnya.</p>

                                <div class="flex flex-wrap items-center gap-gutter-md pt-1">
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary px-gutter-xl py-3.5 font-label text-label-lg text-light-on-primary transition-opacity duration-state-change hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container dark:focus-visible:ring-dark-primary">
                                        Daftar sekarang
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                    </a>
                                    <a href="{{ route('login') }}" class="font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface">
                                        Sudah punya akun? Masuk
                                    </a>
                                </div>
                            </div>

                            <div class="relative flex justify-center">
                                <span class="absolute h-56 w-56 rounded-full border border-light-secondary/20 dark:border-dark-secondary/20" aria-hidden="true"></span>
                                <span class="absolute h-72 w-72 rounded-full border border-light-primary/10 dark:border-dark-primary/10" aria-hidden="true"></span>
                                <span class="absolute h-44 w-44 rounded-full bg-light-secondary-container/70 blur-3xl dark:bg-dark-secondary-container/25" aria-hidden="true"></span>

                                <x-mascot
                                    name="biawak_helmet_portrait"
                                    alt="Maskot biawak dengan helm astronot"
                                    class="relative h-56 w-auto drop-shadow-[0_20px_40px_rgba(37,99,235,0.20)] sm:h-64 lg:h-72"
                                    width="831"
                                    height="851"
                                />
                            </div>
                        </div>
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
