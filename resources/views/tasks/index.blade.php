<x-app-layout>
    <div
        class="mx-auto flex max-w-6xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl"
        x-data="{
            view: (localStorage.getItem('tasks-view') || localStorage.getItem('dikerjain_tasks_view')) === 'list' ? 'list' : 'grid',
            setView(mode) {
                this.view = mode;
                try {
                    localStorage.setItem('tasks-view', mode);
                    localStorage.setItem('dikerjain_tasks_view', mode);
                } catch (e) {}
            },
        }"
    >
        <!-- Page Header -->
        <div class="flex flex-col gap-gutter-lg sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Tugas</h1>
                <p class="text-pretty font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Kelola tugasmu dan pecah jadi langkah kecil.
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-gutter-md self-start sm:self-auto">
                <x-mascot name="biawak_ruler" class="hidden h-20 w-auto drop-shadow-[0_10px_20px_rgba(37,99,235,0.16)] sm:block" width="440" height="480" />

                <a href="{{ route('tasks.create') }}" class="inline-flex shrink-0 items-center justify-center gap-gutter-sm self-start rounded-full bg-light-primary px-gutter-lg py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container dark:focus-visible:ring-dark-primary sm:self-auto">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
                    <span>Tugas Baru</span>
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-light-success/30 bg-light-success-container px-gutter-md py-3 font-body text-body-sm text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container">
                {{ session('status') }}
            </div>
        @endif

        <!-- Filter Card -->
        <section aria-label="Filter tugas" class="flex flex-col gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Filter tugas</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Persempit daftar berdasarkan status atau kuadran.
                </p>
            </div>

            <form method="GET" action="{{ route('tasks.index') }}" class="grid grid-cols-1 items-end gap-gutter-md sm:grid-cols-2 lg:grid-cols-12">
                <div class="flex flex-col gap-gutter-xs lg:col-span-4">
                    <label for="status" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Status</label>
                    <select id="status" name="status" class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary">
                        <option value="" @selected($statusFilter === null)>Semua status</option>
                        <option value="todo" @selected($statusFilter === 'todo')>Belum</option>
                        <option value="doing" @selected($statusFilter === 'doing')>Dikerjakan</option>
                        <option value="done" @selected($statusFilter === 'done')>Selesai</option>
                    </select>
                </div>

                <div class="flex flex-col gap-gutter-xs lg:col-span-5">
                    <label for="quadrant" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Kuadran</label>
                    <select id="quadrant" name="quadrant" class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary">
                        <option value="" @selected($quadrantFilter === null)>Semua kuadran</option>
                        <option value="Q1" @selected($quadrantFilter === 'Q1')>Q1 — Penting + mendesak</option>
                        <option value="Q2" @selected($quadrantFilter === 'Q2')>Q2 — Penting + tidak mendesak</option>
                        <option value="Q3" @selected($quadrantFilter === 'Q3')>Q3 — Tidak penting + mendesak</option>
                        <option value="Q4" @selected($quadrantFilter === 'Q4')>Q4 — Tidak penting + tidak mendesak</option>
                    </select>
                </div>

                <div class="flex items-center gap-gutter-sm sm:col-span-2 lg:col-span-3">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-full bg-light-primary px-gutter-lg py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:opacity-90 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                        Terapkan
                    </button>

                    @if ($hasFilters)
                        <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <!-- Info Row & View Toggle -->
        <div class="flex items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ $tasks->total() }} {{ $hasFilters ? __('tugas cocok') : __('tugas') }}
            </span>

            <div class="inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container p-1 dark:border-dark-outline-variant dark:bg-dark-surface-container" role="group" aria-label="Mode tampilan daftar tugas">
                <button
                    type="button"
                    @click="setView('list')"
                    :aria-pressed="view === 'list'"
                    :class="view === 'list' ? 'bg-light-primary-container text-light-primary dark:bg-dark-surface-container-high dark:text-dark-primary' : 'text-light-on-surface-variant hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full transition-colors duration-state-change"
                    title="Tampilan daftar"
                    aria-label="Tampilan daftar"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">view_list</span>
                </button>
                <button
                    type="button"
                    @click="setView('grid')"
                    :aria-pressed="view === 'grid'"
                    :class="view === 'grid' ? 'bg-light-primary-container text-light-primary dark:bg-dark-surface-container-high dark:text-dark-primary' : 'text-light-on-surface-variant hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full transition-colors duration-state-change"
                    title="Tampilan kartu"
                    aria-label="Tampilan kartu"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">grid_view</span>
                </button>
            </div>
        </div>

        @if ($tasks->isEmpty())
            <section class="flex flex-col items-center justify-center gap-gutter-md rounded-xl border border-dashed border-light-outline-variant p-gutter-xl text-center dark:border-dark-outline-variant">
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-light-surface-container-low text-light-on-surface-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">assignment</span>
                </span>
                <div class="flex max-w-sm flex-col gap-gutter-xs">
                    @if ($hasFilters)
                        <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Tidak ada tugas yang cocok</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Coba ubah pilihan filter atau tampilkan semua tugas.
                        </p>
                    @else
                        <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Belum ada tugas</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Mulai dengan membuat tugas pertamamu.
                        </p>
                    @endif
                </div>
                @if ($hasFilters)
                    <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest">
                        Reset filter
                    </a>
                @else
                    <a href="{{ route('tasks.create') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary px-gutter-lg py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:opacity-90 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
                        Buat Tugas
                    </a>
                @endif
            </section>
        @else
            <section
                aria-label="Daftar tugas"
                :class="view === 'grid' ? 'grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2 lg:grid-cols-3' : 'grid grid-cols-1 items-stretch gap-gutter-md'"
            >
                @foreach ($tasks as $item)
                    @php
                        $task = $item['task'];
                        $rarity = $item['rarity'];

                        $subtaskProgress = $task->subtasks_count > 0
                            ? round(($task->completed_subtasks_count / $task->subtasks_count) * 100)
                            : 0;
                    @endphp

                    <article class="relative flex h-full flex-col justify-between gap-gutter-lg rounded-xl border-2 bg-light-surface-container/80 p-gutter-lg transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 dark:bg-dark-surface-container/70 {{ $rarity['border'] }} {{ $rarity['glow'] }} {{ $rarity['hoverGlow'] }}">
                        <div class="flex flex-col gap-gutter-md">
                            <header class="flex items-center justify-between gap-gutter-sm">
                                <div class="flex flex-wrap items-center gap-gutter-xs">
                                    <x-task-status-badge :status="$task->status" />
                                    <x-quadrant-badge :quadrant="$task->quadrant" />
                                </div>

                                <div
                                    class="relative flex shrink-0 items-center"
                                    x-data="{ open: false }"
                                    @keydown.escape.window="open = false"
                                    @click.outside="open = false"
                                >
                                    <button
                                        type="button"
                                        @click="open = ! open"
                                        :aria-expanded="open"
                                        aria-haspopup="menu"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-high hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-on-surface"
                                        title="Aksi tugas"
                                        aria-label="Aksi tugas"
                                    >
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">more_horiz</span>
                                    </button>

                                    <div x-show="open" x-cloak x-transition class="absolute right-0 top-9 z-20 flex items-center rounded-full border border-light-outline-variant bg-light-surface-container p-1 shadow-lg dark:border-dark-outline-variant dark:bg-dark-surface-container" role="menu">
                                        <a href="{{ route('tasks.show', $task) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface-variant transition-colors hover:bg-light-surface-container-high hover:text-light-primary dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-primary" title="Lihat detail tugas" aria-label="Lihat detail tugas" role="menuitem">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                                        </a>

                                        @if ($task->status === 'done')
                                            <form method="POST" action="{{ route('tasks.reopen', $task) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface-variant transition-colors hover:bg-light-warning-container hover:text-light-warning dark:text-dark-on-surface-variant dark:hover:bg-dark-warning-container dark:hover:text-dark-warning" title="Buka lagi tugas" aria-label="Buka lagi tugas" role="menuitem">
                                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">replay</span>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface-variant transition-colors hover:bg-light-success-container hover:text-light-success dark:text-dark-on-surface-variant dark:hover:bg-dark-success-container dark:hover:text-dark-success" title="Tandai selesai" aria-label="Tandai selesai" role="menuitem">
                                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('tasks.edit', $task) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface-variant transition-colors hover:bg-light-surface-container-high hover:text-light-primary dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-primary" title="Edit tugas" aria-label="Edit tugas" role="menuitem">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>

                                        <button
                                            type="button"
                                            @click="open = false; $dispatch('open-delete-task', { url: @js(route('tasks.destroy', $task)), title: @js($task->title) })"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface-variant transition-colors hover:bg-light-error-container hover:text-light-error dark:text-dark-on-surface-variant dark:hover:bg-dark-error-container dark:hover:text-dark-error"
                                            title="Hapus tugas"
                                            aria-label="Hapus tugas"
                                            role="menuitem"
                                        >
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </header>

                            <div class="flex flex-col gap-gutter-xs">
                                <a href="{{ route('tasks.show', $task) }}" class="line-clamp-2 font-title text-title-md text-light-on-surface transition-colors hover:text-light-primary dark:text-dark-on-surface dark:hover:text-dark-primary">
                                    {{ $task->title }}
                                </a>
                                @if ($task->description)
                                    <p class="line-clamp-2 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        {{ $task->description }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <footer class="flex flex-col gap-gutter-md border-t border-light-outline-variant/60 pt-gutter-sm dark:border-dark-outline-variant/60">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center gap-1.5 font-body text-body-sm tabular-nums {{ $task->deadline && $task->deadline->isPast() && $task->status !== 'done' ? 'text-light-error dark:text-dark-error' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_today</span>
                                    @if ($task->start_date && $task->deadline)
                                        {{ $task->start_date->format('d M Y, H:i') }} — {{ $task->deadline->format('d M Y, H:i') }}
                                    @elseif ($task->start_date)
                                        Mulai {{ $task->start_date->format('d M Y, H:i') }}
                                    @elseif ($task->deadline)
                                        {{ $task->deadline->format('d M Y, H:i') }}
                                    @else
                                        Tanpa deadline
                                    @endif
                                </span>

                                @if ($task->subtasks_count > 0)
                                    <span class="font-mono text-mono-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        {{ $task->completed_subtasks_count }}/{{ $task->subtasks_count }}
                                    </span>
                                @endif
                            </div>

                            @if ($task->subtasks_count > 0)
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Progres subtugas</span>
                                        <span class="font-mono text-mono-sm tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ $subtaskProgress }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-light-surface-container-high dark:bg-dark-surface-container-high">
                                        <div class="h-full rounded-full bg-light-primary dark:bg-dark-primary" style="width: {{ $subtaskProgress }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </footer>
                    </article>
                @endforeach
            </section>
        @endif

        @if ($tasks->hasPages())
            <div class="pt-gutter-md">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

    <x-delete-task-modal />
</x-app-layout>
