<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                    {{ __('Tugas') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Kelola tugasmu dan pecah jadi langkah kecil.
                </p>
            </div>

            <a href="{{ route('tasks.create') }}">
                <x-primary-button type="button">
                    {{ __('Tugas Baru') }}
                </x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div
            class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8"
            x-data="{
                view: localStorage.getItem('tasks-view') === 'list' ? 'list' : 'grid',
                setView(mode) {
                    this.view = mode;
                    localStorage.setItem('tasks-view', mode);
                },
            }"
        >
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" action="{{ route('tasks.index') }}" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                        {{ __('Filter tugas') }}
                    </h3>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Persempit daftar berdasarkan status atau kuadran.') }}
                    </p>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] sm:items-end">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Status') }}
                        </label>
                        <select
                            id="status"
                            name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100"
                        >
                            <option value="" @selected($statusFilter === null)>{{ __('Semua status') }}</option>
                            <option value="todo" @selected($statusFilter === 'todo')>{{ __('Belum') }}</option>
                            <option value="doing" @selected($statusFilter === 'doing')>{{ __('Dikerjakan') }}</option>
                            <option value="done" @selected($statusFilter === 'done')>{{ __('Selesai') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="quadrant" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Kuadran') }}
                        </label>
                        <select
                            id="quadrant"
                            name="quadrant"
                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100"
                        >
                            <option value="" @selected($quadrantFilter === null)>{{ __('Semua kuadran') }}</option>
                            <option value="Q1" @selected($quadrantFilter === 'Q1')>{{ __('Q1 - Penting + mendesak') }}</option>
                            <option value="Q2" @selected($quadrantFilter === 'Q2')>{{ __('Q2 - Penting + tidak mendesak') }}</option>
                            <option value="Q3" @selected($quadrantFilter === 'Q3')>{{ __('Q3 - Tidak penting + mendesak') }}</option>
                            <option value="Q4" @selected($quadrantFilter === 'Q4')>{{ __('Q4 - Tidak penting + tidak mendesak') }}</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <x-primary-button>
                            {{ __('Terapkan') }}
                        </x-primary-button>

                        @if ($hasFilters)
                            <a
                                href="{{ route('tasks.index') }}"
                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-900"
                            >
                                {{ __('Reset') }}
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $tasks->total() }} {{ $hasFilters ? __('tugas cocok') : __('tugas') }}
                </p>

                <div class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white p-1 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <button
                        type="button"
                        @click="setView('list')"
                        :class="view === 'list'
                            ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300'
                            : 'text-gray-400 hover:bg-gray-50 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200'"
                        :aria-pressed="view === 'list'"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-md transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        title="Tampilan daftar"
                        aria-label="Tampilan daftar"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        @click="setView('grid')"
                        :class="view === 'grid'
                            ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300'
                            : 'text-gray-400 hover:bg-gray-50 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200'"
                        :aria-pressed="view === 'grid'"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-md transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        title="Tampilan kartu"
                        aria-label="Tampilan kartu"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75h6.5v6.5h-6.5v-6.5Zm10 0h6.5v6.5h-6.5v-6.5Zm-10 10h6.5v6.5h-6.5v-6.5Zm10 0h6.5v6.5h-6.5v-6.5Z" />
                        </svg>
                    </button>
                </div>
            </div>

            @if ($tasks->isEmpty())
                <div class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center dark:border-gray-700 dark:bg-gray-900">
                    @if ($hasFilters)
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Tidak ada tugas yang cocok') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ __('Coba ubah pilihan filter atau tampilkan semua tugas.') }}
                        </p>
                        <a href="{{ route('tasks.index') }}" class="mt-4 inline-flex">
                            <x-secondary-button type="button">
                                {{ __('Reset filter') }}
                            </x-secondary-button>
                        </a>
                    @else
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Belum ada tugas') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Mulai dengan membuat tugas pertamamu.
                        </p>
                        <a href="{{ route('tasks.create') }}" class="mt-4 inline-flex">
                            <x-primary-button type="button">
                                {{ __('Buat Tugas') }}
                            </x-primary-button>
                        </a>
                    @endif
                </div>
            @else
                <div :class="view === 'grid'
                    ? 'grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3'
                    : 'flex flex-col gap-4'"
                >
                    @foreach ($tasks as $item)
                        @php
                            $task = $item['task'];
                            $rarity = $item['rarity'];

                            $subtaskProgress = $task->subtasks_count > 0
                                ? round(($task->completed_subtasks_count / $task->subtasks_count) * 100)
                                : 0;
                        @endphp

                        <article class="relative flex h-full flex-col overflow-hidden rounded-xl border-2 bg-slate-50/60 p-5 transition duration-300 hover:-translate-y-0.5 dark:bg-gray-900/60 {{ $rarity['border'] }} {{ $rarity['glow'] }} {{ $rarity['hoverGlow'] }}">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-task-status-badge :status="$task->status" />
                                        <x-quadrant-badge :quadrant="$task->quadrant" />
                                    </div>

                                    <h3 class="mt-2 text-base font-semibold leading-snug text-gray-900 dark:text-gray-100">
                                        <a
                                            href="{{ route('tasks.show', $task) }}"
                                            class="transition hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-50 dark:hover:text-indigo-300 dark:focus:ring-offset-gray-900"
                                        >
                                            {{ $task->title }}
                                        </a>
                                    </h3>
                                </div>

                                <div
                                    class="relative flex shrink-0 items-center"
                                    x-data="{ open: false }"
                                    @keydown.escape.window="open = false"
                                    @click.outside="open = false"
                                >
                                    <button
                                        type="button"
                                        @click="open = !open"
                                        :aria-expanded="open"
                                        aria-haspopup="menu"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                                        title="Aksi tugas"
                                        aria-label="Aksi tugas"
                                    >
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Zm0 6a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Zm0 6a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                                        </svg>
                                    </button>

                                    <div
                                        x-show="open"
                                        x-cloak
                                        x-transition
                                        class="absolute right-9 top-0 z-20 flex items-center"
                                        role="menu"
                                    >
                                        <div class="flex items-center gap-1">
                                            <a
                                                href="{{ route('tasks.show', $task) }}"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 transition hover:bg-indigo-50 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-gray-300 dark:hover:bg-indigo-500/10 dark:hover:text-indigo-300"
                                                title="Lihat detail tugas"
                                                aria-label="Lihat detail tugas"
                                                role="menuitem"
                                            >
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                </svg>
                                            </a>

                                            @if ($task->status === 'done')
                                                <form method="POST" action="{{ route('tasks.reopen', $task) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 transition hover:bg-amber-50 hover:text-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:text-gray-300 dark:hover:bg-amber-500/10 dark:hover:text-amber-300"
                                                        title="Buka lagi tugas"
                                                        aria-label="Buka lagi tugas"
                                                        role="menuitem"
                                                    >
                                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 transition hover:bg-emerald-50 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:text-gray-300 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-300"
                                                        title="Tandai selesai"
                                                        aria-label="Tandai selesai"
                                                        role="menuitem"
                                                    >
                                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                            <a
                                                href="{{ route('tasks.edit', $task) }}"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 transition hover:bg-indigo-50 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-gray-300 dark:hover:bg-indigo-500/10 dark:hover:text-indigo-300"
                                                title="Edit tugas"
                                                aria-label="Edit tugas"
                                                role="menuitem"
                                            >
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($task->description)
                                <p class="mt-3 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $task->description }}
                                </p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-500 dark:text-gray-400">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                    @if ($task->start_date && $task->deadline)
                                        <span>Jadwal:</span>
                                        <span>{{ $task->start_date->format('d M Y, H:i') }}</span>
                                        <span>s/d</span>
                                        <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-amber-600 dark:text-amber-400' : '' }}">
                                            {{ $task->deadline->format('d M Y, H:i') }}
                                        </span>
                                    @elseif ($task->start_date)
                                        <span>Mulai:</span>
                                        <span>{{ $task->start_date->format('d M Y, H:i') }}</span>
                                    @elseif ($task->deadline)
                                        <span>Deadline:</span>
                                        <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-amber-600 dark:text-amber-400' : '' }}">
                                            {{ $task->deadline->format('d M Y, H:i') }}
                                        </span>
                                    @else
                                        <span>Jadwal:</span>
                                        <span>tidak ada</span>
                                    @endif
                                </span>

                                @if ($task->subtasks_count > 0)
                                    <span>
                                        Subtugas: {{ $task->completed_subtasks_count }}/{{ $task->subtasks_count }}
                                    </span>
                                @endif
                            </div>

                            @if ($task->subtasks_count > 0)
                                <div class="mt-auto pt-4">
                                    <div class="flex items-center justify-between text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                        <span>Progres subtugas</span>
                                        <span>{{ $task->completed_subtasks_count }}/{{ $task->subtasks_count }}</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-sky-400" style="width: {{ $subtaskProgress }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($tasks->hasPages())
                <div class="pt-2">
                    {{ $tasks->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
