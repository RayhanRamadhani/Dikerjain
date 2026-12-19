<x-app-layout>
    <div class="mx-auto flex max-w-6xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
        <!-- Back Link & Header -->
        <div class="flex flex-col gap-gutter-md">
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-1.5 self-start font-label text-label-md uppercase text-light-on-surface-variant transition-colors duration-state-change hover:text-light-primary dark:text-dark-on-surface-variant dark:hover:text-dark-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                {{ __('Kembali ke tugas') }}
            </a>

            <div class="flex flex-col gap-gutter-lg md:flex-row md:items-center md:justify-between">
                <div class="flex min-w-0 flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <x-task-status-badge :status="$task->status" />
                        <x-quadrant-badge :quadrant="$task->quadrant" with-label />
                    </div>
                    <h1 class="text-balance font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">
                        {{ $task->title }}
                    </h1>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-gutter-sm">
                    <a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center justify-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                        {{ __('Edit') }}
                    </a>

                    @if ($task->status === 'done')
                        <form method="POST" action="{{ route('tasks.reopen', $task) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">replay</span>
                                {{ __('Buka lagi') }}
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('tasks.complete', $task) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-light-primary px-gutter-lg py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:opacity-90 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                                {{ __('Tandai selesai') }}
                            </button>
                        </form>
                    @endif

                    <button
                        type="button"
                        x-data
                        x-on:click="$dispatch('open-delete-task', { url: @js(route('tasks.destroy', $task)), title: @js($task->title) })"
                        class="inline-flex items-center justify-center gap-1.5 rounded-full border border-light-error/30 bg-light-error-container px-gutter-lg py-2.5 font-label text-label-lg text-light-on-error-container transition-colors duration-state-change hover:opacity-90 dark:border-dark-error/30 dark:bg-dark-error-container dark:text-dark-on-error-container"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        {{ __('Hapus') }}
                    </button>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-light-success/30 bg-light-success-container px-gutter-md py-3 font-body text-body-sm text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <!-- Left 2/3: Deskripsi & Subtugas -->
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <article class="flex flex-col gap-gutter-md rounded-xl border-2 bg-light-surface-container/80 p-gutter-lg dark:bg-dark-surface-container/70 lg:p-gutter-xl {{ $rarity['border'] }} {{ $rarity['glow'] }}">
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Deskripsi') }}</span>

                    @if ($task->description)
                        <p class="max-w-prose whitespace-pre-line text-pretty font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                            {{ $task->description }}
                        </p>
                    @else
                        <p class="font-body text-body-md italic text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Belum ada deskripsi.') }}
                        </p>
                    @endif
                </article>

                <article class="flex flex-col gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
                    @php
                        $completedSubtasks = $task->subtasks->where('is_done', true)->count();
                        $totalSubtasks = $task->subtasks->count();
                        $subtaskProgress = $totalSubtasks > 0
                            ? round(($completedSubtasks / $totalSubtasks) * 100)
                            : 0;
                    @endphp

                    <header class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-md">
                            <div class="flex items-baseline gap-gutter-sm">
                                <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Subtugas') }}</h2>
                                <span class="font-body text-body-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ $completedSubtasks }}/{{ $totalSubtasks }} {{ __('selesai') }}
                                </span>
                            </div>
                            @if ($totalSubtasks > 0)
                                <span class="font-mono text-mono-md tabular-nums text-light-primary dark:text-dark-primary">{{ $subtaskProgress }}%</span>
                            @endif
                        </div>

                        @if ($totalSubtasks > 0)
                            <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-high dark:bg-dark-surface-container-high">
                                <div class="h-full rounded-full bg-light-primary transition-all duration-state-change dark:bg-dark-primary" style="width: {{ $subtaskProgress }}%"></div>
                            </div>
                        @endif
                    </header>

                    <div class="flex flex-col gap-gutter-sm">
                        @forelse ($task->subtasks as $subtask)
                            <div class="flex items-center justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                                <div class="flex min-w-0 items-center gap-gutter-md">
                                    <form method="POST" action="{{ route('tasks.subtasks.toggle', [$task, $subtask]) }}" class="shrink-0">
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            aria-pressed="{{ $subtask->is_done ? 'true' : 'false' }}"
                                            title="{{ $subtask->is_done ? __('Tandai belum selesai') : __('Tandai selesai') }}"
                                            class="inline-flex h-5 w-5 items-center justify-center rounded-sm border transition focus:outline-none focus:ring-2 focus:ring-light-primary focus:ring-offset-2 focus:ring-offset-light-surface-container-low dark:focus:ring-dark-primary dark:focus:ring-offset-dark-surface-container-low {{ $subtask->is_done ? 'border-light-success bg-light-success text-light-on-success dark:border-dark-success dark:bg-dark-success dark:text-dark-on-success' : 'border-light-outline bg-light-surface-container-low text-transparent hover:border-light-success dark:border-dark-outline dark:bg-dark-surface-container-low dark:hover:border-dark-success' }}"
                                        >
                                            <span class="material-symbols-outlined text-label-md" aria-hidden="true">check</span>
                                        </button>
                                    </form>

                                    <p class="font-body text-body-md {{ $subtask->is_done ? 'text-light-on-surface-variant line-through dark:text-dark-on-surface-variant' : 'text-light-on-surface dark:text-dark-on-surface' }}">
                                        {{ $subtask->title }}
                                    </p>
                                </div>

                                <x-quadrant-badge :quadrant="$subtask->quadrant" class="shrink-0" />
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-light-outline-variant p-gutter-lg text-center dark:border-dark-outline-variant">
                                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ __('Belum ada subtugas untuk tugas ini.') }}
                                </p>
                            </div>
                        @endforelse
                    </div>
                </article>
            </div>

            <!-- Right 1/3: Ringkasan & Stopwatch -->
            <div class="flex flex-col gap-gutter-lg lg:col-span-4">
                <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Ringkasan') }}</span>

                    <dl class="flex flex-col gap-gutter-md">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <dt class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Status') }}</dt>
                            <dd><x-task-status-badge :status="$task->status" /></dd>
                        </div>

                        <div class="flex items-center justify-between gap-gutter-sm">
                            <dt class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Kuadran') }}</dt>
                            <dd><x-quadrant-badge :quadrant="$task->quadrant" /></dd>
                        </div>

                        <div class="flex items-start justify-between gap-gutter-sm">
                            <dt class="shrink-0 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Jadwal') }}</dt>
                            <dd class="text-right font-body text-body-sm tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                @if ($task->start_date && $task->deadline)
                                    {{ $task->start_date->format('d M Y, H:i') }} s/d<br>
                                    <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-light-error dark:text-dark-error' : '' }}">
                                        {{ $task->deadline->format('d M Y, H:i') }}
                                    </span>
                                @elseif ($task->start_date)
                                    {{ $task->start_date->format('d M Y, H:i') }}
                                @elseif ($task->deadline)
                                    <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-light-error dark:text-dark-error' : '' }}">
                                        {{ $task->deadline->format('d M Y, H:i') }}
                                    </span>
                                @else
                                    <span class="text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Tidak ada') }}</span>
                                @endif
                            </dd>
                        </div>

                        @if ($task->completed_at)
                            <div class="flex items-start justify-between gap-gutter-sm">
                                <dt class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Selesai pada') }}</dt>
                                <dd class="text-right font-body text-body-sm tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                    {{ $task->completed_at->format('d M Y, H:i') }}
                                </dd>
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-gutter-sm">
                            <dt class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Dibuat') }}</dt>
                            <dd class="font-body text-body-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ $task->created_at?->format('d M Y, H:i') }}
                            </dd>
                        </div>
                    </dl>
                </article>

                @includeIf('tasks._timer', ['task' => $task])
            </div>
        </div>
    </div>

    <x-delete-task-modal />
</x-app-layout>
