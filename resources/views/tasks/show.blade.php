<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <a
                    href="{{ route('tasks.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-gray-500 transition hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-gray-400 dark:hover:text-indigo-300"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    {{ __('Kembali ke tugas') }}
                </a>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <x-task-status-badge :status="$task->status" />
                    <x-quadrant-badge :quadrant="$task->quadrant" with-label />
                </div>

                <h2 class="mt-2 text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                    {{ $task->title }}
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('tasks.edit', $task) }}" class="inline-flex">
                    <x-secondary-button type="button">
                        {{ __('Edit') }}
                    </x-secondary-button>
                </a>

                @if ($task->status === 'done')
                    <form method="POST" action="{{ route('tasks.reopen', $task) }}">
                        @csrf
                        @method('PATCH')

                        <x-secondary-button type="submit">
                            {{ __('Buka lagi') }}
                        </x-secondary-button>
                    </form>
                @else
                    <form method="POST" action="{{ route('tasks.complete', $task) }}">
                        @csrf
                        @method('PATCH')

                        <x-primary-button>
                            {{ __('Tandai selesai') }}
                        </x-primary-button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    <section class="rounded-xl border-2 bg-slate-50/60 p-6 dark:bg-gray-900/60 {{ $rarity['border'] }} {{ $rarity['glow'] }}">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                            {{ __('Deskripsi') }}
                        </p>

                        @if ($task->description)
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                                {{ $task->description }}
                            </p>
                        @else
                            <p class="mt-3 text-sm italic text-gray-500 dark:text-gray-400">
                                {{ __('Belum ada deskripsi.') }}
                            </p>
                        @endif
                    </section>

                    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        @php
                            $completedSubtasks = $task->subtasks->where('is_done', true)->count();
                            $totalSubtasks = $task->subtasks->count();
                            $subtaskProgress = $totalSubtasks > 0
                                ? round(($completedSubtasks / $totalSubtasks) * 100)
                                : 0;
                        @endphp

                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ __('Subtugas') }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $completedSubtasks }}/{{ $totalSubtasks }} {{ __('selesai') }}
                                </p>
                            </div>

                            @if ($totalSubtasks > 0)
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    {{ $subtaskProgress }}%
                                </span>
                            @endif
                        </div>

                        @if ($totalSubtasks > 0)
                            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-sky-400" style="width: {{ $subtaskProgress }}%"></div>
                            </div>
                        @endif

                        <div class="mt-5 space-y-3">
                            @forelse ($task->subtasks as $subtask)
                                <div class="flex items-start gap-3 rounded-lg border border-gray-200 bg-gray-50/70 p-3 dark:border-white/10 dark:bg-gray-800/40">
                                    <form method="POST" action="{{ route('tasks.subtasks.toggle', [$task, $subtask]) }}" class="shrink-0">
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            aria-pressed="{{ $subtask->is_done ? 'true' : 'false' }}"
                                            title="{{ $subtask->is_done ? __('Tandai belum selesai') : __('Tandai selesai') }}"
                                            class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-md border transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50 dark:focus:ring-offset-gray-800 {{ $subtask->is_done ? 'border-emerald-500 bg-emerald-500 text-white dark:border-emerald-400 dark:bg-emerald-500' : 'border-gray-300 bg-white text-transparent hover:border-emerald-500 dark:border-gray-600 dark:bg-gray-900' }}"
                                        >
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                        </button>
                                    </form>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-medium {{ $subtask->is_done ? 'text-gray-400 line-through dark:text-gray-500' : 'text-gray-800 dark:text-gray-200' }}">
                                                {{ $subtask->title }}
                                            </p>
                                            <x-quadrant-badge :quadrant="$subtask->quadrant" />
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center dark:border-gray-700">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('Belum ada subtugas untuk tugas ini.') }}
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <aside class="space-y-6">
                    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        <h3 class="text-sm font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                            {{ __('Ringkasan') }}
                        </h3>

                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Status') }}</dt>
                                <dd><x-task-status-badge :status="$task->status" /></dd>
                            </div>

                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Kuadran') }}</dt>
                                <dd><x-quadrant-badge :quadrant="$task->quadrant" /></dd>
                            </div>

                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-gray-500 dark:text-gray-400">{{ __('Jadwal') }}</dt>
                                <dd class="text-right text-gray-700 dark:text-gray-300">
                                    @if ($task->start_date && $task->deadline)
                                        <span>{{ $task->start_date->format('d M Y, H:i') }}</span>
                                        <span class="text-gray-400 dark:text-gray-500">s/d</span>
                                        <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-amber-600 dark:text-amber-400' : '' }}">
                                            {{ $task->deadline->format('d M Y, H:i') }}
                                        </span>
                                    @elseif ($task->start_date)
                                        <span>{{ $task->start_date->format('d M Y, H:i') }}</span>
                                    @elseif ($task->deadline)
                                        <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-amber-600 dark:text-amber-400' : '' }}">
                                            {{ $task->deadline->format('d M Y, H:i') }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500">{{ __('Tidak ada') }}</span>
                                    @endif
                                </dd>
                            </div>

                            @if ($task->completed_at)
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Selesai pada') }}</dt>
                                    <dd class="text-right text-gray-700 dark:text-gray-300">
                                        {{ $task->completed_at->format('d M Y, H:i') }}
                                    </dd>
                                </div>
                            @endif

                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Dibuat') }}</dt>
                                <dd class="text-right text-gray-700 dark:text-gray-300">
                                    {{ $task->created_at?->format('d M Y, H:i') }}
                                </dd>
                            </div>
                        </dl>
                    </section>

                    @includeIf('tasks._timer', ['task' => $task])
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
