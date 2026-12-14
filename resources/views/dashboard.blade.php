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
            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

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

            <!-- Baris Atas: Timeline Gantt Chart (Kiri) + Kondisi Kamu (Kanan) -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Timeline Gantt Chart -->
                <section
                    class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2 dark:border-white/10 dark:bg-gray-900"
                    x-data="{ ganttView: 'week' }"
                >
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Timeline (Gantt Chart)') }}
                            </h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                                <span x-show="ganttView === 'week'">{{ $gantt['week']['range_label'] }}</span>
                                <span x-show="ganttView === 'month'" x-cloak>{{ $gantt['month']['range_label'] }}</span>
                                · {{ __('Urutan Q1 (atas) → Q4 (bawah)') }}
                            </p>
                        </div>

                        <div class="inline-flex rounded-lg border border-gray-200 bg-gray-100 p-1 text-xs font-medium dark:border-white/10 dark:bg-gray-800">
                            <button
                                type="button"
                                @click="ganttView = 'week'"
                                :class="ganttView === 'week'
                                    ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-900 dark:text-gray-100'
                                    : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200'"
                                class="rounded-md px-3 py-1.5 transition"
                            >
                                {{ __('Per Minggu') }}
                            </button>
                            <button
                                type="button"
                                @click="ganttView = 'month'"
                                :class="ganttView === 'month'
                                    ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-900 dark:text-gray-100'
                                    : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200'"
                                class="rounded-md px-3 py-1.5 transition"
                            >
                                {{ __('Per Bulan') }}
                            </button>
                        </div>
                    </div>

                    @foreach (['week', 'month'] as $mode)
                        @php
                            $chart = $gantt[$mode];
                            $colCount = count($chart['columns']);
                        @endphp

                        <div
                            x-show="ganttView === '{{ $mode }}'"
                            @if ($mode === 'month') x-cloak @endif
                            class="mt-5 overflow-x-auto"
                        >
                            @if (count($chart['rows']) > 0)
                                <div class="min-w-[600px]">
                                    <!-- Header Kolom Tanggal -->
                                    <div class="flex items-end border-b border-gray-200 pb-2 dark:border-white/10">
                                        <div class="w-48 shrink-0 pe-3 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                            {{ __('Tugas') }}
                                        </div>
                                        <div
                                            class="grid flex-1"
                                            style="grid-template-columns: repeat({{ $colCount }}, minmax(0, 1fr));"
                                        >
                                            @foreach ($chart['columns'] as $col)
                                                <div class="text-center">
                                                    @if ($col['show_label'])
                                                        <span class="block text-[10px] font-semibold leading-tight {{ $col['is_today'] ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400' }}">
                                                            {{ $col['label'] }}
                                                        </span>
                                                        @if ($col['sub'] !== '')
                                                            <span class="block text-[10px] leading-tight {{ $col['is_today'] ? 'font-bold text-indigo-600 dark:text-indigo-400' : 'text-gray-400 dark:text-gray-500' }}">
                                                                {{ $col['sub'] }}
                                                            </span>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Baris Gantt -->
                                    <div class="divide-y divide-gray-100 dark:divide-white/5">
                                        @foreach ($chart['rows'] as $row)
                                            <div class="flex items-center py-2.5">
                                                <a
                                                    href="{{ $row['url'] }}"
                                                    class="flex w-48 shrink-0 items-center gap-2 pe-3 group"
                                                    title="{{ $row['title'] }} ({{ $row['date_range'] }})"
                                                >
                                                    <x-quadrant-badge :quadrant="$row['quadrant']" />
                                                    <span class="truncate text-xs font-medium text-gray-800 transition group-hover:text-indigo-600 dark:text-gray-200 dark:group-hover:text-indigo-400">
                                                        {{ $row['title'] }}
                                                    </span>
                                                </a>

                                                <div class="relative h-7 flex-1 rounded bg-gray-100/80 dark:bg-gray-800/60">
                                                    <!-- Garis grid vertikal -->
                                                    <div
                                                        class="pointer-events-none absolute inset-0 grid"
                                                        style="grid-template-columns: repeat({{ $colCount }}, minmax(0, 1fr));"
                                                    >
                                                        @foreach ($chart['columns'] as $col)
                                                            <div class="border-s border-gray-200/70 first:border-s-0 dark:border-white/5"></div>
                                                        @endforeach
                                                    </div>

                                                    <!-- Penanda Hari Ini -->
                                                    @if ($chart['today_pct'] !== null)
                                                        <div
                                                            class="pointer-events-none absolute inset-y-0 z-10 w-0.5 bg-indigo-500/80"
                                                            style="left: {{ $chart['today_pct'] }}%"
                                                        ></div>
                                                    @endif

                                                    <!-- Bar Tugas -->
                                                    <a
                                                        href="{{ $row['url'] }}"
                                                        title="{{ $row['title'] }} · {{ $row['date_range'] }}{{ $row['is_overdue'] ? ' (Terlambat)' : '' }}"
                                                        class="absolute top-1 bottom-1 z-20 flex items-center overflow-hidden rounded {{ $row['bar_class'] }} {{ $row['is_overdue'] ? 'ring-2 ring-rose-400/70 ring-offset-1 ring-offset-white dark:ring-offset-gray-900' : '' }} {{ $row['is_clipped_left'] ? 'rounded-s-none' : '' }} {{ $row['is_clipped_right'] ? 'rounded-e-none' : '' }} transition"
                                                        style="left: {{ $row['left_pct'] }}%; width: {{ $row['width_pct'] }}%;"
                                                    >
                                                        @if ($mode === 'week')
                                                            <span class="truncate px-2 text-[10px] font-semibold text-white">
                                                                {{ $row['date_range'] }}
                                                            </span>
                                                        @endif
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="rounded-lg border border-dashed border-gray-300 px-4 py-10 text-center dark:border-gray-700">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $mode === 'week'
                                            ? __('Belum ada tugas ber-deadline di minggu ini.')
                                            : __('Belum ada tugas ber-deadline di bulan ini.') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <!-- Legenda -->
                    <div class="mt-4 flex flex-wrap items-center gap-4 border-t border-gray-200 pt-3 text-xs text-gray-600 dark:border-white/10 dark:text-gray-400">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-sm bg-rose-500"></span> Q1
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-sm bg-indigo-500"></span> Q2
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-sm bg-amber-500"></span> Q3
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-sm bg-slate-400 dark:bg-slate-500"></span> Q4
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-3 w-0.5 bg-indigo-500"></span> {{ __('Hari ini') }}
                        </span>
                    </div>
                </section>

                <!-- Kartu Kondisi Kamu & Beban Tugas -->
                <aside class="flex">
                    <section class="flex w-full flex-col rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Kondisi Kamu') }}
                            </h3>
                            <button
                                type="button"
                                x-data
                                x-on:click="$dispatch('open-modal', 'condition-modal')"
                                class="text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                            >
                                {{ __('Atur kondisi →') }}
                            </button>
                        </div>

                        <div class="flex-1">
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
                                        {{ __('Belum ada data kondisi. Atur kondisimu untuk tahu kesiapan kerja dan saran durasi.') }}
                                    </p>
                                </div>
                            @endif
                        </div>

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
                            <x-secondary-button
                                type="button"
                                class="w-full justify-center"
                                x-data
                                x-on:click="$dispatch('open-modal', 'condition-modal')"
                            >
                                {{ __('Atur Kondisi') }}
                            </x-secondary-button>
                        </div>
                    </section>
                </aside>
            </div>

            <!-- Baris Bawah: Tugas Sekilas (Full Width, Rata Kanan-Kiri) -->
            <section class="w-full rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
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
        </div>
    </div>

    <!-- Modal Atur Kondisi (Fuzzy Mamdani) -->
    <x-modal name="condition-modal" :show="$errors->has('energy') || $errors->has('stress')" maxWidth="lg" focusable>
        <form
            method="POST"
            action="{{ route('condition.store') }}"
            class="p-6"
            x-data="{
                energy: {{ (int) old('energy', $conditionSummary['energy'] ?? 5) }},
                stress: {{ (int) old('stress', $conditionSummary['stress'] ?? 5) }},
            }"
        >
            @csrf
            <input type="hidden" name="redirect_to" value="dashboard" />

            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Atur Kondisi Sekarang') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('Geser skala 1–10 sesuai kondisi yang kamu rasakan saat ini.') }}
                    </p>
                </div>

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="rounded-md p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/10 dark:hover:text-gray-200"
                    aria-label="{{ __('Tutup') }}"
                >
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Beban Tugas Otomatis -->
            <div class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-800/60">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Beban Tugas Saat Ini (otomatis)') }}
                    </span>
                    <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                        {{ number_format($workload, 1) }} <span class="text-xs font-normal text-gray-500 dark:text-gray-400">/ 10</span>
                    </span>
                </div>
                <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                    <div
                        class="h-full rounded-full bg-indigo-500 transition-all"
                        style="width: {{ min(100, ($workload / 10) * 100) }}%"
                    ></div>
                </div>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                    {{ __('Dihitung otomatis dari kuadran & deadline tugas aktif milikmu.') }}
                </p>
            </div>

            <div class="mt-6 space-y-6">
                <div>
                    <div class="flex items-center justify-between">
                        <x-input-label for="modal-energy" :value="__('Energi (1–10)')" />
                        <span class="text-sm font-semibold text-gray-900 dark:text-gray-100" x-text="energy"></span>
                    </div>
                    <input
                        id="modal-energy"
                        name="energy"
                        type="range"
                        min="1"
                        max="10"
                        step="1"
                        x-model.number="energy"
                        class="mt-2 h-2 w-full cursor-pointer appearance-none rounded-lg bg-gray-200 accent-emerald-500 dark:bg-gray-700"
                    />
                    <div class="mt-1 flex justify-between text-xs text-gray-500 dark:text-gray-400">
                        <span>1 (Lelah)</span>
                        <span>5 (Cukup)</span>
                        <span>10 (Segar)</span>
                    </div>
                    <x-input-error :messages="$errors->get('energy')" class="mt-2" />
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <x-input-label for="modal-stress" :value="__('Stres (1–10)')" />
                        <span class="text-sm font-semibold text-gray-900 dark:text-gray-100" x-text="stress"></span>
                    </div>
                    <input
                        id="modal-stress"
                        name="stress"
                        type="range"
                        min="1"
                        max="10"
                        step="1"
                        x-model.number="stress"
                        class="mt-2 h-2 w-full cursor-pointer appearance-none rounded-lg bg-gray-200 accent-rose-500 dark:bg-gray-700"
                    />
                    <div class="mt-1 flex justify-between text-xs text-gray-500 dark:text-gray-400">
                        <span>1 (Tenang)</span>
                        <span>5 (Sedang)</span>
                        <span>10 (Tinggi)</span>
                    </div>
                    <x-input-error :messages="$errors->get('stress')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button type="button" x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>
                <x-primary-button>
                    {{ __('Hitung & Simpan Kondisi') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
