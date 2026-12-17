<header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-gutter-md border-b border-light-outline-variant bg-light-surface-container/95 px-gutter-md backdrop-blur-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low/95 md:px-gutter-lg">
    <div class="flex items-center gap-gutter-md">
        <button
            type="button"
            @click="sidebarOpen = ! sidebarOpen"
            :aria-expanded="sidebarOpen"
            aria-label="Buka atau tutup menu navigasi"
            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface dark:focus-visible:ring-dark-primary"
        >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-gutter-sm rounded-full pr-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:focus-visible:ring-dark-primary">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-primary text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
            </span>
            <span class="font-headline text-title-lg text-light-on-surface dark:text-dark-on-surface">
                {{ config('app.name', 'Dikerjain') }}
            </span>
        </a>
    </div>

    <!-- Profile Dropdown -->
    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
        <button
            type="button"
            @click="open = ! open"
            :aria-expanded="open"
            aria-haspopup="true"
            class="inline-flex items-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-low p-1.5 pr-gutter-md transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-high focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container dark:hover:bg-dark-surface-container-high dark:focus-visible:ring-dark-primary"
        >
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-primary-container font-label text-label-md text-light-on-primary-container dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                {{ mb_substr(Auth::user()->name, 0, 1) }}
            </span>
            <span class="hidden font-label text-label-lg text-light-on-surface dark:text-dark-on-surface sm:inline">
                {{ Auth::user()->name }}
            </span>
            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant" aria-hidden="true">expand_more</span>
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute right-0 z-40 mt-gutter-sm w-56 rounded-lg border border-light-outline-variant bg-light-surface-container p-gutter-sm shadow-lg dark:border-dark-outline-variant dark:bg-dark-surface-container"
            role="menu"
        >
            <a href="{{ route('profile.edit') }}" role="menuitem" class="flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-low dark:text-dark-on-surface dark:hover:bg-dark-surface-container-high">
                <span class="material-symbols-outlined text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant" aria-hidden="true">person</span>
                <span>Profil &amp; Keamanan</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" role="menuitem" class="flex w-full items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-body text-body-md text-light-error transition-colors duration-state-change hover:bg-light-error-container/50 dark:text-dark-error dark:hover:bg-dark-error-container/30">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>
