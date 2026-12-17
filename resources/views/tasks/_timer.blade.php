@php
    $timerUser = auth()->user();
    $activeTimer = $timerUser?->timeLogs()
        ->with('task:id,title')
        ->whereNull('ended_at')
        ->latest('started_at')
        ->first();

    $isRunningOnThisTask = $activeTimer !== null && $activeTimer->task_id === $task->id;
    $isRunningOnOtherTask = $activeTimer !== null && $activeTimer->task_id !== $task->id;

    $completedSeconds = $task->totalSeconds();
    $activeStartedAtMs = $isRunningOnThisTask ? $activeTimer->started_at->getTimestampMs() : null;

    $latestCondition = $timerUser?->conditionLogs()
        ->latest('created_at')
        ->latest('id')
        ->first();

    $recommendedSession = $latestCondition !== null
        ? \App\Services\FuzzyMamdani::evaluate(
            energy: (float) $latestCondition->energy,
            stress: (float) $latestCondition->stress,
            workload: \App\Services\TaskLoad::forUser($timerUser),
        )
        : null;

    $recommendedMinutes = $recommendedSession['recommended_minutes'] ?? null;
    $targetSeconds = $recommendedMinutes !== null ? $recommendedMinutes * 60 : null;
@endphp

<section
    class="flex flex-col gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container"
    x-data="{
        running: @js($isRunningOnThisTask),
        startedAtMs: @js($activeStartedAtMs),
        baseSeconds: @js($completedSeconds),
        targetSeconds: @js($targetSeconds),
        elapsedSeconds: 0,
        intervalId: null,
        notified: false,
        muted: localStorage.getItem('dikerjain_timer_muted') === '1',
        notifPermission: ('Notification' in window) ? Notification.permission : 'unsupported',
        taskTitle: @js($task->title),
        init() {
            this.syncElapsed();
            if (this.targetSeconds !== null && this.elapsedSeconds >= this.targetSeconds) {
                this.notified = true;
            }
            if (this.running && this.startedAtMs) {
                this.intervalId = setInterval(() => this.syncElapsed(), 1000);
            }
        },
        destroy() {
            if (this.intervalId) {
                clearInterval(this.intervalId);
            }
        },
        syncElapsed() {
            if (this.running && this.startedAtMs) {
                this.elapsedSeconds = Math.max(0, Math.floor((Date.now() - this.startedAtMs) / 1000));
                if (!this.notified && this.targetSeconds !== null && this.elapsedSeconds >= this.targetSeconds) {
                    this.notified = true;
                    this.onTargetReached();
                }
            } else {
                this.elapsedSeconds = 0;
            }
        },
        toggleMute() {
            this.muted = !this.muted;
            localStorage.setItem('dikerjain_timer_muted', this.muted ? '1' : '0');
            if (!this.muted) {
                this.playChime();
            }
        },
        async requestNotification() {
            if (!('Notification' in window)) {
                return;
            }
            this.notifPermission = await Notification.requestPermission();
        },
        playChime() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) {
                    return;
                }
                const ctx = new AudioCtx();
                const playTone = (freq, startOffset, duration) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + startOffset);
                    gain.gain.setValueAtTime(0.001, ctx.currentTime + startOffset);
                    gain.gain.exponentialRampToValueAtTime(0.18, ctx.currentTime + startOffset + 0.03);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + startOffset + duration);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + startOffset);
                    osc.stop(ctx.currentTime + startOffset + duration);
                };
                playTone(587.33, 0, 0.35);
                playTone(880.0, 0.22, 0.55);
            } catch (e) {
                // Ignore browser autoplay restrictions silently.
            }
        },
        onTargetReached() {
            if (!this.muted) {
                this.playChime();
            }
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification('Target sesi tercapai!', {
                    body: `Kamu sudah fokus mengerjakan '${this.taskTitle}'. Saatnya istirahat sebentar.`,
                });
            }
        },
        format(totalSec) {
            const safe = Math.max(0, Math.floor(totalSec));
            const h = Math.floor(safe / 3600);
            const m = Math.floor((safe % 3600) / 60);
            const s = safe % 60;
            return [h, m, s].map((v) => String(v).padStart(2, '0')).join(':');
        },
        get totalWithActive() {
            return this.baseSeconds + this.elapsedSeconds;
        },
        get sessionProgress() {
            if (!this.targetSeconds || this.targetSeconds <= 0) {
                return 0;
            }
            return Math.min(100, Math.round((this.elapsedSeconds / this.targetSeconds) * 100));
        },
        get reachedTarget() {
            return this.running && this.targetSeconds !== null && this.elapsedSeconds >= this.targetSeconds;
        },
    }"
>
    <header class="flex items-center justify-between gap-gutter-sm">
        <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
            {{ __('Stopwatch') }}
        </span>

        @if ($isRunningOnThisTask)
            <span class="inline-flex items-center gap-1.5 rounded-full bg-light-success-container px-3 py-1 font-label text-label-sm text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container">
                <span class="h-2 w-2 animate-pulse rounded-full bg-light-success dark:bg-dark-success"></span>
                {{ __('Berjalan') }}
            </span>
        @else
            <span class="inline-flex items-center rounded-full bg-light-surface-container-high px-3 py-1 font-label text-label-sm text-light-on-surface-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant">
                {{ __('Siap') }}
            </span>
        @endif
    </header>

    <div class="flex flex-col items-center gap-gutter-xs rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-lg text-center dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
        <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
            {{ $isRunningOnThisTask ? __('Sesi Berjalan') : __('Total Waktu Tugas') }}
        </span>
        <span
            class="font-mono text-display-lg-mobile font-bold tabular-nums tracking-tight text-light-on-surface dark:text-dark-on-surface"
            x-text="running ? format(elapsedSeconds) : format(baseSeconds)"
        >
            {{ gmdate('H:i:s', $completedSeconds) }}
        </span>
        @if ($isRunningOnThisTask)
            <span class="font-mono text-mono-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ __('Total:') }} <span x-text="format(totalWithActive)"></span>
            </span>
        @endif
    </div>

    @if ($recommendedMinutes !== null)
        <div class="flex flex-col gap-gutter-sm rounded-md border border-light-primary/20 bg-light-primary-container/50 p-gutter-md dark:border-dark-primary/20 dark:bg-dark-surface-container-high">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Target sesuai kondisi') }}
                </span>
                <span class="font-label text-label-md tabular-nums text-light-primary dark:text-dark-primary">
                    {{ $recommendedMinutes }} {{ __('menit') }}
                </span>
            </div>

            @if ($isRunningOnThisTask)
                <div class="h-2 w-full overflow-hidden rounded-full bg-light-surface-container-lowest dark:bg-dark-surface-container-low">
                    <div
                        class="h-full rounded-full transition-all duration-500"
                        :class="reachedTarget ? 'bg-light-success dark:bg-dark-success' : 'bg-light-primary dark:bg-dark-primary'"
                        :style="`width: ${sessionProgress}%`"
                    ></div>
                </div>
                <p class="font-body text-body-sm text-light-success dark:text-dark-success" x-show="reachedTarget" x-cloak>
                    {{ __('Target sesi tercapai! Kamu bisa istirahat sebentar.') }}
                </p>

                <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-t border-light-primary/20 pt-gutter-sm dark:border-dark-primary/20">
                    <button type="button" @click="toggleMute()" class="font-body text-body-sm font-medium text-light-primary hover:underline dark:text-dark-primary" x-text="muted ? '🔇 Suara nonaktif' : '🔊 Suara aktif'"></button>

                    <button type="button" x-show="notifPermission === 'default'" x-cloak @click="requestNotification()" class="font-body text-body-sm font-medium text-light-primary hover:underline dark:text-dark-primary">
                        {{ __('Aktifkan notif browser') }}
                    </button>

                    <span x-show="notifPermission === 'granted'" x-cloak class="font-body text-body-sm text-light-success dark:text-dark-success">
                        {{ __('Notif browser aktif') }}
                    </span>
                </div>
            @endif
        </div>
    @else
        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
            <a href="{{ route('condition.index') }}" class="font-medium text-light-primary hover:underline dark:text-dark-primary">
                {{ __('Cek kondisi kamu') }}
            </a>
            {{ __('untuk dapat saran durasi sesi kerja.') }}
        </p>
    @endif

    @if ($isRunningOnOtherTask && $activeTimer->task)
        <div class="rounded-lg border border-light-warning/30 bg-light-warning-container p-gutter-md font-body text-body-sm text-light-on-warning-container dark:border-dark-warning/30 dark:bg-dark-warning-container dark:text-dark-on-warning-container">
            {{ __('Stopwatch sedang aktif di tugas') }}
            <a href="{{ route('tasks.show', $activeTimer->task) }}" class="font-semibold underline">
                {{ $activeTimer->task->title }}
            </a>.
            {{ __('Memulai di sini akan menghentikannya otomatis.') }}
        </div>
    @endif

    <div>
        @if ($isRunningOnThisTask)
            <form method="POST" action="{{ route('timer.stop') }}">
                @csrf
                <button type="submit" class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-full bg-light-error px-gutter-lg py-3 font-label text-label-lg text-light-on-error transition-colors duration-state-change hover:opacity-90 dark:bg-dark-error dark:text-dark-on-error">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">stop_circle</span>
                    {{ __('Berhenti') }}
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('tasks.timer.start', $task) }}">
                @csrf
                <button type="submit" class="inline-flex w-full items-center justify-center gap-gutter-sm rounded-full bg-light-primary px-gutter-lg py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:opacity-90 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">play_circle</span>
                    {{ __('Mulai') }}
                </button>
            </form>
        @endif
    </div>
</section>
