<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                    {{ __('Dashboard') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Ringkasan tugas, jadwal deadline, dan kesiapan kerjamu hari ini.') }}
                </p>
            </div>

            <a href="{{ route('tasks.create') }}" class="inline-flex">
                <x-primary-button type="button">
                    {{ __('+ Buat Tugas') }}
                </x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            @if ($activeTimer && $activeTimer->task)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-emerald-500"></span>
                        <span>
                            {{ __('Stopwatch sedang berjalan untuk:') }}
                            <strong class="font-semibold">{{ $activeTimer->task->title }}</strong>
                        </span>
                    </div>
                    <a
                        href="{{ route('tasks.show', $activeTimer->task) }}"
                        class="font-semibold underline hover:text-emerald-900 dark:hover:text-emerald-100"
                    >
                        {{ __('Buka tugas →') }}
                    </a>
                </div>
            @endif

            <!-- 5 Kartu Statistik -->
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        {{ __('Total Tugas') }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $stats['total'] }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        {{ __('Selesai') }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $stats['completed'] }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        {{ __('Belum Selesai') }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-sky-600 dark:text-sky-400">
                        {{ $stats['active'] }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        {{ __('Terlambat') }}
                    </p>
                    <p class="mt-2 text-2xl font-bold {{ $stats['overdue'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-900 dark:text-gray-100' }}">
                        {{ $stats['overdue'] }}
                    </p>
                </div>

                <div class="col-span-2 rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:col-span-1 dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        {{ __('Waktu Minggu Ini') }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{ $stats['weekly_work_formatted'] }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    <!-- Tugas Sekilas (5 Teratas) -->
                    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ __('Tugas Sekilas') }}
                                </h3>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('5 prioritas teratas berdasarkan kuadran Eisenhower & deadline.') }}
                                </p>
                            </div>
                            <a
                                href="{{ route('tasks.index') }}"
                                class="shrink-0 text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                            >
                                {{ __('Lihat semua →') }}
                            </a>
                        </div>

                        <div class="mt-4 divide-y divide-gray-200 dark:divide-white/10">
                            @forelse ($topTasks as $task)
                                <a
                                    href="{{ route('tasks.show', $task) }}"
                                    class="flex flex-wrap items-center justify-between gap-3 py-3.5 transition hover:bg-gray-50/70 sm:px-2 sm:-mx-2 sm:rounded-lg dark:hover:bg-white/5"
                                >
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <x-quadrant-badge :quadrant="$task->quadrant" />
                                            <span class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $task->title }}
                                            </span>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                            @if ($task->deadline)
                                                <span class="{{ $task->deadline->isPast() ? 'font-medium text-rose-600 dark:text-rose-400' : '' }}">
                                                    {{ __('Deadline:') }} {{ $task->deadline->format('d M Y, H:i') }}
                                                </span>
                                            @else
                                                <span>{{ __('Tanpa deadline') }}</span>
                                            @endif

                                            @if ($task->subtasks_count > 0)
                                                <span>
                                                    {{ __('Subtugas:') }} {{ $task->completed_subtasks_count }}/{{ $task->subtasks_count }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <x-task-status-badge :status="$task->status" />
                                </a>
                            @empty
                                <div class="py-8 text-center">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('Belum ada tugas aktif. Yuk buat tugas pertamamu!') }}
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    <!-- Timeline Deadline -->
                    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Timeline Deadline') }}
                        </h3>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                            {{ __('Daftar tugas ber-deadline yang perlu diperhatikan.') }}
                        </p>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($timeline as $key => $group)
                                @php
                                    $headerColor = match ($key) {
                                        'overdue' => 'text-rose-600 dark:text-rose-400',
                                        'today' => 'text-amber-600 dark:text-amber-400',
                                        'tomorrow' => 'text-sky-600 dark:text-sky-400',
                                        default => 'text-gray-600 dark:text-gray-300',
                                    };
                                @endphp

                                <div class="rounded-lg border border-gray-200 bg-gray-50/70 p-4 dark:border-white/10 dark:bg-gray-800/40">
                                    <div class="flex items-center justify-between">
                                        <h4 class="text-xs font-semibold uppercase tracking-wider {{ $headerColor }}">
                                            {{ $group['label'] }}
                                        </h4>
                                        <span class="rounded-full bg-white px-2 py-0.5 text-xs font-semibold text-gray-700 shadow-sm dark:bg-gray-900 dark:text-gray-300">
                                            {{ $group['tasks']->count() }}
                                        </span>
                                    </div>

                                    <ul class="mt-3 space-y-2">
                                        @forelse ($group['tasks'] as $task)
                                            <li>
                                                <a
                                                    href="{{ route('tasks.show', $task) }}"
                                                    class="block rounded-md px-2 py-1.5 text-sm transition hover:bg-white dark:hover:bg-gray-900"
                                                >
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="truncate font-medium text-gray-800 dark:text-gray-200">
                                                            {{ $task->title }}
                                                        </span>
                                                        <x-quadrant-badge :quadrant="$task->quadrant" />
                                                    </div>
                                                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                                        {{ $task->deadline->format('d M, H:i') }}
                                                    </p>
                                                </a>
                                            </li>
                                        @empty
                                            <li class="text-xs italic text-gray-400 dark:text-gray-500">
                                                {{ __('Tidak ada tugas.') }}
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <!-- Sidebar Kanan: Kondisi Kamu & Beban Tugas -->
                <aside class="space-y-6">
                    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Kondisi Kamu') }}
                            </h3>
                            <a
                                href="{{ route('condition.index') }}"
                                class="text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                            >
                                {{ __('Cek kondisi →') }}
                            </a>
                        </div>

                        @if ($conditionSummary)
                            @php
                                $badgeClasses = match (true) {
                                    $conditionSummary['score'] < 40 => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                                    $conditionSummary['score'] < 70 => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                                    default => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
                                };
                            @endphp

                            <div class="mt-5 text-center">
                                <p class="text-4xl font-bold text-gray-900 dark:text-gray-100">
                                    {{ number_format($conditionSummary['score'], 2) }}
                                </p>
                                <span class="mt-2 inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClasses }}">
                                    {{ $conditionSummary['label'] }}
                                </span>
                            </div>

                            <div class="mt-4 flex items-center justify-between rounded-lg border border-indigo-200 bg-indigo-50/70 px-3 py-2 text-xs dark:border-indigo-500/30 dark:bg-indigo-500/10">
                                <span class="font-medium text-indigo-800 dark:text-indigo-200">
                                    {{ __('Saran durasi') }}
                                </span>
                                <span class="font-bold text-indigo-700 dark:text-indigo-300">
                                    {{ $conditionSummary['recommended_minutes'] }} {{ __('menit') }}
                                </span>
                            </div>

                            <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                                {{ $conditionSummary['advice'] }}
                            </p>

                            @if ($conditionSummary['checked_at'])
                                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('Terakhir dicek') }} {{ $conditionSummary['checked_at']->diffForHumans() }}
                                </p>
                            @endif
                        @else
                            <div class="mt-5 rounded-lg border border-dashed border-gray-300 p-4 text-center dark:border-gray-700">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ __('Belum ada data kondisi. Cek kondisimu untuk tahu kesiapan kerja dan saran durasi.') }}
                                </p>
                            </div>
                        @endif

                        <!-- Beban Tugas Saat Ini -->
                        <div class="mt-6 border-t border-gray-200 pt-5 dark:border-white/10">
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('Beban Tugas Saat Ini') }}
                                </span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ number_format($workload, 1) }} <span class="text-xs font-normal text-gray-500 dark:text-gray-400">/ 10</span>
                                </span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                <div
                                    class="h-full rounded-full bg-indigo-500 transition-all"
                                    style="width: {{ min(100, ($workload / 10) * 100) }}%"
                                ></div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('condition.index') }}" class="block">
                                <x-secondary-button type="button" class="w-full justify-center">
                                    {{ __('Perbarui Kondisi') }}
                                </x-secondary-button>
                            </a>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
