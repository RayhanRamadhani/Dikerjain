<x-app-layout>
    @php
        $totalTasks = max(0, (int) $stats['total']);
        $completedTasks = max(0, (int) $stats['completed']);
        $overdueTasks = max(0, (int) $stats['overdue']);
        $pendingTasks = max(0, (int) $stats['active'] - $overdueTasks);

        $completedPct = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
        $pendingPct = $totalTasks > 0 ? round(($pendingTasks / $totalTasks) * 100, 1) : 0;
        $overduePct = $totalTasks > 0 ? round(($overdueTasks / $totalTasks) * 100, 1) : 0;

        $donutSegments = [
            ['count' => $completedTasks, 'percentage' => $completedPct, 'class' => 'stroke-light-success dark:stroke-dark-success'],
            ['count' => $pendingTasks, 'percentage' => $pendingPct, 'class' => 'stroke-light-info dark:stroke-dark-info'],
            ['count' => $overdueTasks, 'percentage' => $overduePct, 'class' => 'stroke-light-error dark:stroke-dark-error'],
        ];

        $circumference = 2 * M_PI * 46;
        $gap = $totalTasks > 0 ? min(6, ($circumference / $totalTasks) * 0.25) : 0;
        $offset = 0;
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
        <!-- Page Header -->
        <div class="flex flex-col gap-gutter-lg sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">
                    {{ __('Dashboard') }}
                </h1>
                <p class="text-pretty font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Ringkasan tugas, jadwal deadline, dan kesiapan kerjamu hari ini.') }}
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-gutter-md self-start sm:self-auto">
                <x-mascot name="biawak_task" class="hidden h-20 w-auto drop-shadow-[0_10px_20px_rgba(37,99,235,0.16)] sm:block lg:h-24" width="429" height="480" />

                <a href="{{ route('tasks.create') }}" class="inline-flex shrink-0 items-center justify-center gap-gutter-sm rounded-full bg-light-primary px-gutter-lg py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:opacity-90 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
                    <span>{{ __('Buat Tugas') }}</span>
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-light-success/30 bg-light-success-container px-gutter-lg py-gutter-md font-body text-body-md text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container">
                {{ session('status') }}
            </div>
        @endif

        <!-- Active Stopwatch Banner -->
        @if ($activeTimer && $activeTimer->task)
            <section aria-label="Stopwatch aktif" class="flex flex-col gap-gutter-md rounded-xl border border-light-success/30 bg-light-success-container/60 px-gutter-lg py-gutter-md dark:border-dark-success/30 dark:bg-dark-success-container/40 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-gutter-md">
                    <span class="inline-block h-2.5 w-2.5 shrink-0 animate-pulse rounded-full bg-light-success dark:bg-dark-success" role="status" aria-label="Stopwatch berjalan"></span>
                    <p class="font-body text-body-md text-light-on-success-container dark:text-dark-on-success-container">
                        {{ __('Stopwatch sedang berjalan untuk:') }}
                        <strong class="font-semibold">{{ $activeTimer->task->title }}</strong>
                    </p>
                </div>
                <div class="flex shrink-0 items-center justify-between gap-gutter-md sm:justify-end">
                    <span class="rounded-full bg-light-surface-container-lowest/70 px-3 py-1 font-mono text-mono-md tabular-nums text-light-on-success-container dark:bg-dark-surface-container-lowest/60 dark:text-dark-on-success-container">
                        {{ $activeTimer->started_at?->diffForHumans() }}
                    </span>
                    <a href="{{ route('tasks.show', $activeTimer->task) }}" class="inline-flex items-center gap-1 rounded-full px-gutter-md py-1.5 font-label text-label-lg text-light-on-success-container transition-colors duration-state-change hover:bg-light-surface-container-lowest/50 dark:text-dark-on-success-container dark:hover:bg-dark-surface-container-lowest/40">
                        <span>{{ __('Buka tugas') }}</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </section>
        @endif

        <!-- Statistik Grafik Tugas & Waktu Fokus -->
        <section aria-label="Grafik statistik tugas" class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-12">
            <!-- Left: Ringkasan Status Tugas -->
            <article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:col-span-7 lg:p-gutter-xl">
                <header class="flex items-start justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Ringkasan Tugas') }}
                        </h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Distribusi status dari :total tugasmu saat ini.', ['total' => $totalTasks]) }}
                        </p>
                    </div>
                    <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-light-outline-variant bg-light-surface-container-low px-3 py-1 font-label text-label-sm text-light-on-surface-variant dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant">
                        {{ rtrim(rtrim(number_format($completedPct, 1, '.', ''), '0'), '.') }}% {{ __('selesai') }}
                    </span>
                </header>

                <div class="flex flex-col items-center gap-gutter-xl sm:flex-row">
                    <!-- SVG Donut Chart -->
                    <div class="relative flex h-36 w-36 shrink-0 items-center justify-center">
                        <svg class="h-full w-full -rotate-90" viewBox="0 0 120 120" role="img" aria-label="Grafik donat: {{ $completedTasks }} selesai, {{ $pendingTasks }} belum selesai, {{ $overdueTasks }} terlambat">
                            <circle cx="60" cy="60" r="46" fill="none" stroke-width="11" class="stroke-light-surface-container-high dark:stroke-dark-surface-container-high"></circle>

                            @foreach ($donutSegments as $segment)
                                @if ($segment['count'] > 0)
                                    @php
                                        $arcLength = ($segment['percentage'] / 100) * $circumference;
                                        $dashLength = max(0, $arcLength - $gap);
                                    @endphp
                                    <circle
                                        cx="60"
                                        cy="60"
                                        r="46"
                                        fill="none"
                                        stroke-width="11"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ round($dashLength, 2) }} {{ round($circumference, 2) }}"
                                        stroke-dashoffset="{{ round(-$offset, 2) }}"
                                        class="{{ $segment['class'] }}"
                                    ></circle>
                                    @php
                                        $offset += $arcLength;
                                    @endphp
                                @endif
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="font-headline text-headline-lg tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ $totalTasks }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Total') }}</span>
                        </div>
                    </div>

                    <!-- Breakdown Bars -->
                    <div class="flex w-full flex-1 flex-col gap-gutter-md">
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="h-2.5 w-2.5 rounded-full bg-light-success dark:bg-dark-success"></span>
                                    {{ __('Selesai') }}
                                </span>
                                <span class="font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                    {{ $completedTasks }} <span class="text-light-on-surface-variant dark:text-dark-on-surface-variant">({{ $completedPct }}%)</span>
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low">
                                <div class="h-full rounded-full bg-light-success dark:bg-dark-success" style="width: {{ $completedPct }}%"></div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="h-2.5 w-2.5 rounded-full bg-light-info dark:bg-dark-info"></span>
                                    {{ __('Belum Selesai') }}
                                </span>
                                <span class="font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                    {{ $pendingTasks }} <span class="text-light-on-surface-variant dark:text-dark-on-surface-variant">({{ $pendingPct }}%)</span>
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low">
                                <div class="h-full rounded-full bg-light-info dark:bg-dark-info" style="width: {{ $pendingPct }}%"></div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center gap-2 font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                                    <span class="h-2.5 w-2.5 rounded-full bg-light-error dark:bg-dark-error"></span>
                                    {{ __('Terlambat') }}
                                </span>
                                <span class="font-mono text-mono-md tabular-nums {{ $overdueTasks > 0 ? 'text-light-error dark:text-dark-error' : 'text-light-on-surface dark:text-dark-on-surface' }}">
                                    {{ $overdueTasks }} <span class="text-light-on-surface-variant dark:text-dark-on-surface-variant">({{ $overduePct }}%)</span>
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low">
                                <div class="h-full rounded-full bg-light-error dark:bg-dark-error" style="width: {{ $overduePct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Right: Waktu Fokus Minggu Ini -->
            <article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:col-span-5 lg:p-gutter-xl">
                <header class="flex items-start justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Waktu Minggu Ini') }}
                        </span>
                        <span class="font-headline text-headline-lg tabular-nums text-light-primary dark:text-dark-primary">
                            {{ $stats['weekly_work_formatted'] }}
                        </span>
                    </div>

                    @if ($stats['weekly_change_pct'] !== null)
                        <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-sm {{ $stats['weekly_change_pct'] >= 0 ? 'bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container' : 'bg-light-warning-container text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container' }}">
                            {{ $stats['weekly_change_pct'] >= 0 ? '+' : '' }}{{ $stats['weekly_change_pct'] }}% {{ __('minggu ini') }}
                        </span>
                    @endif
                </header>

                <!-- 7-Day Rounded Bar Chart -->
                <div class="grid h-32 grid-cols-7 items-end gap-gutter-sm pt-gutter-sm" role="img" aria-label="Grafik batang waktu fokus harian dari Senin sampai Minggu">
                    @foreach ($dailyFocus as $day)
                        <div class="flex h-full flex-col items-center justify-end gap-2" title="{{ $day['label'] }} {{ $day['date_label'] }} · {{ $day['formatted'] }}">
                            @if ($day['is_today'])
                                <span class="whitespace-nowrap font-mono text-mono-sm tabular-nums text-light-primary dark:text-dark-primary">
                                    {{ $day['formatted'] }}
                                </span>
                            @endif
                            <div class="flex h-20 w-full max-w-[28px] items-end overflow-hidden rounded-full bg-light-surface-container-low p-0.5 dark:bg-dark-surface-container-low">
                                <div class="w-full rounded-full {{ $day['is_today'] ? 'bg-light-primary dark:bg-dark-primary' : 'bg-light-primary/60 dark:bg-dark-primary/50' }}" style="height: {{ $day['height_pct'] }}%"></div>
                            </div>
                            <span class="font-label text-label-sm {{ $day['is_today'] ? 'font-semibold text-light-primary dark:text-dark-primary' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">
                                {{ $day['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Timeline (2/3) & Kondisi Kamu (1/3) -->
        <section class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-12">
            <!-- Timeline Gantt Chart -->
            <article
                class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:col-span-8 lg:p-gutter-xl"
                x-data="{ ganttView: 'week' }"
            >
                <header class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Timeline (Gantt Chart)') }}
                        </h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            <span x-show="ganttView === 'week'">{{ $gantt['week']['range_label'] }}</span>
                            <span x-show="ganttView === 'month'" x-cloak>{{ $gantt['month']['range_label'] }}</span>
                            · {{ __('Urutan Q1 (atas) → Q4 (bawah)') }}
                        </p>
                    </div>

                    <div class="inline-flex self-start rounded-full border border-light-outline-variant bg-light-surface-container-low p-1 dark:border-dark-outline-variant dark:bg-dark-surface-container-low sm:self-auto" role="tablist" aria-label="Rentang waktu timeline">
                        <button
                            type="button"
                            role="tab"
                            @click="ganttView = 'week'"
                            :aria-selected="ganttView === 'week'"
                            :class="ganttView === 'week'
                                ? 'bg-light-surface-container text-light-on-surface shadow-sm dark:bg-dark-surface-container-high dark:text-dark-on-surface'
                                : 'text-light-on-surface-variant hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface'"
                            class="rounded-full px-gutter-md py-1.5 font-label text-label-md transition-colors duration-state-change"
                        >
                            {{ __('Per Minggu') }}
                        </button>
                        <button
                            type="button"
                            role="tab"
                            @click="ganttView = 'month'"
                            :aria-selected="ganttView === 'month'"
                            :class="ganttView === 'month'
                                ? 'bg-light-surface-container text-light-on-surface shadow-sm dark:bg-dark-surface-container-high dark:text-dark-on-surface'
                                : 'text-light-on-surface-variant hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface'"
                            class="rounded-full px-gutter-md py-1.5 font-label text-label-md transition-colors duration-state-change"
                        >
                            {{ __('Per Bulan') }}
                        </button>
                    </div>
                </header>

                @foreach (['week', 'month'] as $mode)
                    @php
                        $chart = $gantt[$mode];
                        $colCount = count($chart['columns']);
                    @endphp

                    <div
                        x-show="ganttView === '{{ $mode }}'"
                        @if ($mode === 'month') x-cloak @endif
                        class="overflow-x-auto pb-gutter-xs"
                    >
                        @if (count($chart['rows']) > 0)
                            <div class="min-w-[600px]">
                                <!-- Header Kolom Tanggal -->
                                <div class="flex items-end gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm dark:border-dark-outline-variant">
                                    <div class="w-48 shrink-0 pe-3 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        {{ __('Tugas') }}
                                    </div>
                                    <div class="grid flex-1" style="grid-template-columns: repeat({{ $colCount }}, minmax(0, 1fr));">
                                        @foreach ($chart['columns'] as $col)
                                            <div class="text-center">
                                                @if ($col['show_label'])
                                                    <span class="block font-label text-label-sm leading-tight {{ $col['is_today'] ? 'font-semibold text-light-primary dark:text-dark-primary' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">
                                                        {{ $col['label'] }}
                                                    </span>
                                                    @if ($col['sub'] !== '')
                                                        <span class="block font-body text-[10px] leading-tight {{ $col['is_today'] ? 'font-semibold text-light-primary dark:text-dark-primary' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">
                                                            {{ $col['sub'] }}
                                                        </span>
                                                    @endif
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Baris Gantt -->
                                <div class="flex flex-col gap-gutter-md pt-gutter-md">
                                    @foreach ($chart['rows'] as $row)
                                        <div class="flex items-center gap-gutter-sm">
                                            <a href="{{ $row['url'] }}" class="flex w-48 shrink-0 items-center gap-gutter-sm truncate pe-3 group" title="{{ $row['title'] }} ({{ $row['date_range'] }})">
                                                <x-quadrant-badge :quadrant="$row['quadrant']" class="shrink-0" />
                                                <span class="truncate font-body text-body-md text-light-on-surface transition-colors group-hover:text-light-primary dark:text-dark-on-surface dark:group-hover:text-dark-primary">
                                                    {{ $row['title'] }}
                                                </span>
                                            </a>

                                            <div class="relative h-8 flex-1 overflow-hidden rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low">
                                                <div class="pointer-events-none absolute inset-0 grid" style="grid-template-columns: repeat({{ $colCount }}, minmax(0, 1fr));">
                                                    @foreach ($chart['columns'] as $col)
                                                        <div class="border-s border-light-outline-variant/50 first:border-s-0 dark:border-dark-outline-variant/50"></div>
                                                    @endforeach
                                                </div>

                                                @if ($chart['today_pct'] !== null)
                                                    <div class="pointer-events-none absolute inset-y-0 z-10 w-0.5 bg-light-primary/70 dark:bg-dark-primary/70" style="left: {{ $chart['today_pct'] }}%"></div>
                                                @endif

                                                <a
                                                    href="{{ $row['url'] }}"
                                                    title="{{ $row['title'] }} · {{ $row['date_range'] }}{{ $row['is_overdue'] ? ' (Terlambat)' : '' }}"
                                                    class="absolute bottom-1 top-1 z-20 flex items-center overflow-hidden rounded-full {{ $row['bar_class'] }} {{ $row['is_overdue'] ? 'ring-2 ring-light-error dark:ring-dark-error' : '' }} {{ $row['is_clipped_left'] ? 'rounded-s-none' : '' }} {{ $row['is_clipped_right'] ? 'rounded-e-none' : '' }} transition"
                                                    style="left: {{ $row['left_pct'] }}%; width: {{ $row['width_pct'] }}%;"
                                                >
                                                    @if ($mode === 'week')
                                                        <span class="truncate px-2 font-label text-label-sm">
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
                            <div class="rounded-lg border border-dashed border-light-outline-variant px-gutter-md py-10 text-center dark:border-dark-outline-variant">
                                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ $mode === 'week'
                                        ? __('Belum ada tugas ber-deadline di minggu ini.')
                                        : __('Belum ada tugas ber-deadline di bulan ini.') }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach

                <!-- Legenda -->
                <footer class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-sm border-t border-light-outline-variant pt-gutter-md dark:border-dark-outline-variant">
                    <span class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <span class="h-2.5 w-2.5 rounded-full bg-light-warning dark:bg-dark-warning"></span> Q1 {{ __('Penting & Mendesak') }}
                    </span>
                    <span class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <span class="h-2.5 w-2.5 rounded-full bg-light-secondary dark:bg-dark-secondary"></span> Q2 {{ __('Penting') }}
                    </span>
                    <span class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <span class="h-2.5 w-2.5 rounded-full bg-light-info dark:bg-dark-info"></span> Q3 {{ __('Mendesak') }}
                    </span>
                    <span class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <span class="h-2.5 w-2.5 rounded-full bg-light-outline dark:bg-dark-outline"></span> Q4 {{ __('Santai') }}
                    </span>
                    <span class="inline-flex items-center gap-2 font-body text-body-sm text-light-primary dark:text-dark-primary">
                        <span class="h-3.5 w-0.5 rounded-full bg-light-primary dark:bg-dark-primary"></span> {{ __('Hari ini') }}
                    </span>
                </footer>
            </article>

            <!-- Kondisi Kamu Card -->
            <article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:col-span-4 lg:p-gutter-xl">
                <div class="flex flex-col gap-gutter-lg">
                    <header class="flex items-center justify-between gap-gutter-sm">
                        <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Kondisi Kamu') }}
                        </h2>
                        <button
                            type="button"
                            x-data
                            x-on:click="$dispatch('open-modal', 'condition-modal')"
                            class="font-label text-label-md text-light-primary hover:underline dark:text-dark-primary"
                        >
                            {{ __('Atur kondisi →') }}
                        </button>
                    </header>

                    @if ($conditionSummary)
                        @php
                            $badgeClasses = match (true) {
                                $conditionSummary['score'] < 40 => 'bg-light-error-container text-light-on-error-container dark:bg-dark-error-container dark:text-dark-on-error-container',
                                $conditionSummary['score'] < 70 => 'bg-light-warning-container text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container',
                                default => 'bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container',
                            };
                        @endphp

                        <div class="flex items-baseline justify-between gap-gutter-md">
                            <span class="font-display text-display-lg tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                {{ number_format($conditionSummary['score'], 2) }}
                            </span>
                            <span role="status" class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 font-label text-label-md {{ $badgeClasses }}">
                                {{ $conditionSummary['label'] }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ __('Saran durasi') }}
                                </span>
                                <span class="font-title text-title-md tabular-nums text-light-primary dark:text-dark-primary">
                                    {{ $conditionSummary['recommended_minutes'] }} {{ __('menit') }}
                                </span>
                            </div>
                            <p class="text-pretty font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ $conditionSummary['advice'] }}
                            </p>
                        </div>

                        @if ($conditionSummary['checked_at'])
                            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ __('Terakhir dicek') }} {{ $conditionSummary['checked_at']->diffForHumans() }}.
                            </p>
                        @endif
                    @else
                        <div class="rounded-md border border-dashed border-light-outline-variant p-gutter-md text-center dark:border-dark-outline-variant">
                            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ __('Belum ada data kondisi. Atur kondisimu untuk tahu kesiapan kerja dan saran durasi.') }}
                            </p>
                        </div>
                    @endif
                </div>

                <footer class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-md dark:border-dark-outline-variant">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ __('Beban Tugas Saat Ini') }}
                            </span>
                            <span class="font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                {{ number_format($workload, 1) }} / 10
                            </span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-high dark:bg-dark-surface-container-high">
                            <div class="h-full rounded-full bg-light-primary transition-all dark:bg-dark-primary" style="width: {{ min(100, ($workload / 10) * 100) }}%"></div>
                        </div>
                    </div>

                    <button
                        type="button"
                        x-data
                        x-on:click="$dispatch('open-modal', 'condition-modal')"
                        class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-3 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">tune</span>
                        {{ __('Atur Kondisi') }}
                    </button>
                </footer>
            </article>
        </section>

        <!-- Tugas Sekilas -->
        <section aria-label="Tugas sekilas" class="flex flex-col gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
            <header class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                        {{ __('Tugas Sekilas') }}
                    </h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        {{ __('5 prioritas teratas berdasarkan kuadran Eisenhower & deadline.') }}
                    </p>
                </div>
                <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center gap-1 self-start rounded-full bg-transparent px-gutter-md py-gutter-sm font-label text-label-lg text-light-primary transition-colors duration-state-change hover:bg-light-primary-container dark:text-dark-primary dark:hover:bg-dark-surface-container-high sm:self-auto">
                    <span>{{ __('Lihat semua') }}</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </header>

            <div class="flex flex-col gap-gutter-sm">
                @forelse ($topTasks as $task)
                    <a
                        href="{{ route('tasks.show', $task) }}"
                        class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low/70 px-gutter-md py-gutter-md transition-transform duration-state-change hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:focus-visible:ring-dark-primary sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex min-w-0 items-center gap-gutter-md">
                            <x-quadrant-badge :quadrant="$task->quadrant" class="shrink-0" />
                            <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">
                                {{ $task->title }}
                            </span>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-gutter-md sm:gap-gutter-lg">
                            <span class="font-body text-body-sm tabular-nums {{ $task->deadline && $task->deadline->isPast() && $task->status !== 'done' ? 'text-light-error dark:text-dark-error' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">
                                @if ($task->deadline)
                                    {{ $task->deadline->format('d M Y, H:i') }}
                                @else
                                    {{ __('Tanpa deadline') }}
                                @endif
                            </span>

                            @if ($task->subtasks_count > 0)
                                <span class="font-mono text-mono-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ $task->completed_subtasks_count }}/{{ $task->subtasks_count }} {{ __('subtugas') }}
                                </span>
                            @endif

                            <x-task-status-badge :status="$task->status" />
                        </div>
                    </a>
                @empty
                    <div class="rounded-lg border border-dashed border-light-outline-variant px-gutter-md py-8 text-center dark:border-dark-outline-variant">
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Belum ada tugas aktif. Yuk buat tugas pertamamu!') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Modal Atur Kondisi -->
    <x-modal name="condition-modal" :show="$errors->has('energy') || $errors->has('stress')" maxWidth="lg" focusable>
        <form
            method="POST"
            action="{{ route('condition.store') }}"
            class="flex flex-col gap-gutter-lg p-gutter-lg sm:p-gutter-xl"
            x-data="{
                energy: {{ (int) old('energy', $conditionSummary['energy'] ?? 5) }},
                stress: {{ (int) old('stress', $conditionSummary['stress'] ?? 5) }},
            }"
        >
            @csrf
            <input type="hidden" name="redirect_to" value="dashboard">

            <header class="flex items-start justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <x-mascot name="biawak_ruler" class="h-16 w-auto shrink-0 drop-shadow-[0_8px_16px_rgba(37,99,235,0.14)] sm:h-20" width="440" height="480" />

                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Atur Kondisi Sekarang') }}
                        </h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Geser skala 1–10 sesuai kondisi yang kamu rasakan saat ini.') }}
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface"
                    aria-label="{{ __('Tutup') }}"
                >
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                </button>
            </header>

            <!-- Beban Tugas Otomatis -->
            <div class="flex flex-col gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                        {{ __('Beban Tugas Saat Ini (otomatis)') }}
                    </span>
                    <span class="font-mono text-mono-md tabular-nums text-light-primary dark:text-dark-primary">
                        {{ number_format($workload, 1) }} / 10
                    </span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-high dark:bg-dark-surface-container-high">
                    <div class="h-full rounded-full bg-light-primary transition-all dark:bg-dark-primary" style="width: {{ min(100, ($workload / 10) * 100) }}%"></div>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Dihitung otomatis dari kuadran & deadline tugas aktif milikmu.') }}
                </p>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <label for="modal-energy" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Energi (1–10)') }}</label>
                        <span class="font-mono text-mono-md tabular-nums text-light-success dark:text-dark-success" x-text="energy"></span>
                    </div>
                    <input
                        id="modal-energy"
                        name="energy"
                        type="range"
                        min="1"
                        max="10"
                        step="1"
                        x-model.number="energy"
                        class="h-2 w-full cursor-pointer accent-light-success dark:accent-dark-success"
                    >
                    <div class="flex justify-between font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <span>1 {{ __('Lelah') }}</span>
                        <span>5 {{ __('Cukup') }}</span>
                        <span>10 {{ __('Segar') }}</span>
                    </div>
                    <x-input-error :messages="$errors->get('energy')" />
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between">
                        <label for="modal-stress" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Stres (1–10)') }}</label>
                        <span class="font-mono text-mono-md tabular-nums text-light-error dark:text-dark-error" x-text="stress"></span>
                    </div>
                    <input
                        id="modal-stress"
                        name="stress"
                        type="range"
                        min="1"
                        max="10"
                        step="1"
                        x-model.number="stress"
                        class="h-2 w-full cursor-pointer accent-light-error dark:accent-dark-error"
                    >
                    <div class="flex justify-between font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <span>1 {{ __('Tenang') }}</span>
                        <span>5 {{ __('Sedang') }}</span>
                        <span>10 {{ __('Tinggi') }}</span>
                    </div>
                    <x-input-error :messages="$errors->get('stress')" />
                </div>
            </div>

            <footer class="flex items-center justify-end gap-gutter-md pt-gutter-sm">
                <x-secondary-button type="button" x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>
                <x-primary-button>
                    {{ __('Hitung & Simpan Kondisi') }}
                </x-primary-button>
            </footer>
        </form>
    </x-modal>
</x-app-layout>
