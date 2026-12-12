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
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            @forelse ($tasks as $task)
                <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg dark:border-white/10 dark:bg-gray-900">
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $task->title }}
                                </h3>

                                @php
                                    $statusLabel = match ($task->status) {
                                        'doing' => 'Dikerjakan',
                                        'done' => 'Selesai',
                                        default => 'Belum',
                                    };

                                    $statusClasses = match ($task->status) {
                                        'doing' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                                        'done' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
                                        default => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
                                    };
                                @endphp

                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            @if ($task->description)
                                <p class="mt-2 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $task->description }}
                                </p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-500 dark:text-gray-400">
                                <span>
                                    Deadline:
                                    @if ($task->deadline)
                                        <span class="{{ $task->deadline->isPast() && $task->status !== 'done' ? 'font-semibold text-rose-600 dark:text-rose-400' : '' }}">
                                            {{ $task->deadline->format('d M Y, H:i') }}
                                        </span>
                                    @else
                                        <span>tidak ada</span>
                                    @endif
                                </span>

                                @if ($task->subtasks_count > 0)
                                    <span>
                                        Subtugas: {{ $task->completed_subtasks_count }}/{{ $task->subtasks_count }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <a
                            href="{{ route('tasks.edit', $task) }}"
                            class="inline-flex shrink-0 items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-900"
                        >
                            {{ __('Edit') }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center dark:border-gray-700 dark:bg-gray-900">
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
                </div>
            @endforelse

            @if ($tasks->hasPages())
                <div class="pt-2">
                    {{ $tasks->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
