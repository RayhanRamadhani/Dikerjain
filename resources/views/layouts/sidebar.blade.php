@php
    $activeTaskCount = Auth::user()->tasks()->where('status', '!=', 'done')->count();
@endphp

<aside
    aria-label="Navigasi utama"
    x-cloak
    class="fixed left-0 top-16 z-20 flex h-[calc(100dvh-4rem)] w-64 shrink-0 flex-col justify-between overflow-y-auto border-r border-light-outline-variant bg-light-surface-container p-gutter-lg transition-all duration-surface-enter ease-surface-enter dark:border-dark-outline-variant dark:bg-dark-surface-container-low lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)]"
    :class="sidebarOpen
        ? 'translate-x-0 lg:w-64 lg:opacity-100'
        : '-translate-x-full lg:w-0 lg:min-w-0 lg:overflow-hidden lg:border-r-0 lg:p-0 lg:opacity-0 lg:pointer-events-none'"
>
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
            <span class="px-gutter-md font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">Menu</span>
            <nav class="flex flex-col gap-gutter-xs" @click="if (window.innerWidth < 1024) sidebarOpen = false">
                <a
                    href="{{ route('dashboard') }}"
                    @if (request()->routeIs('dashboard')) aria-current="page" @endif
                    class="flex items-center justify-between rounded-full px-gutter-md py-3 font-label transition-colors duration-state-change {{ request()->routeIs('dashboard') ? 'bg-light-primary-container text-light-primary dark:bg-dark-surface-container-high dark:text-dark-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-on-surface' }}"
                >
                    <span class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg" @if (request()->routeIs('dashboard')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">dashboard</span>
                        <span class="font-label text-label-lg">Dashboard</span>
                    </span>
                </a>

                <a
                    href="{{ route('tasks.index') }}"
                    @if (request()->is('tasks', 'tasks/*')) aria-current="page" @endif
                    class="flex items-center justify-between rounded-full px-gutter-md py-3 font-label transition-colors duration-state-change {{ request()->is('tasks', 'tasks/*') ? 'bg-light-primary-container text-light-primary dark:bg-dark-surface-container-high dark:text-dark-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-on-surface' }}"
                >
                    <span class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg" @if (request()->is('tasks', 'tasks/*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">checklist</span>
                        <span class="font-label text-label-lg">Tugas</span>
                    </span>
                    <span class="inline-flex items-center justify-center rounded-full bg-light-surface-container-high px-2.5 py-0.5 font-label tabular-nums text-light-on-surface dark:bg-dark-surface-container-highest dark:text-dark-on-surface">
                        <span class="font-label text-label-sm">{{ $activeTaskCount }}</span>
                    </span>
                </a>

            </nav>
        </div>
    </div>

    <div class="flex items-center justify-between gap-gutter-sm border-t border-light-outline-variant pt-gutter-lg dark:border-dark-outline-variant">
        <span class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Tema</span>
        <x-theme-toggle />
    </div>
</aside>
