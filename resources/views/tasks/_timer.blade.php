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
    class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900"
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
    <div class="flex items-center justify-between gap-2">
        <h3 class="text-sm font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400">
            {{ __('Stopwatch') }}
        </h3>

        @if ($isRunningOnThisTask)
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                {{ __('Berjalan') }}
            </span>
        @else
            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                {{ __('Siap') }}
            </span>
        @endif
    </div>

    <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4 text-center dark:border-white/10 dark:bg-gray-800/60">
        <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
            {{ $isRunningOnThisTask ? __('Sesi Berjalan') : __('Total Waktu Tugas') }}
        </p>
        <p
            class="mt-1 font-mono text-3xl font-bold tabular-nums tracking-tight text-gray-900 dark:text-gray-100"
            x-text="running ? format(elapsedSeconds) : format(baseSeconds)"
        >
            {{ gmdate('H:i:s', $completedSeconds) }}
        </p>
        @if ($isRunningOnThisTask)
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                {{ __('Total:') }} <span class="font-mono font-medium tabular-nums" x-text="format(totalWithActive)"></span>
            </p>
        @endif
    </div>

    @if ($recommendedMinutes !== null)
        <div class="mt-4 rounded-lg border border-indigo-200 bg-indigo-50/70 p-3 dark:border-indigo-500/30 dark:bg-indigo-500/10">
            <div class="flex items-center justify-between text-xs">
                <span class="font-medium text-indigo-800 dark:text-indigo-200">
                    {{ __('Target sesuai kondisi') }}
                </span>
                <span class="font-bold text-indigo-700 dark:text-indigo-300">
                    {{ $recommendedMinutes }} {{ __('menit') }}
                </span>
            </div>

            @if ($isRunningOnThisTask)
                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-indigo-200/70 dark:bg-indigo-900/60">
                    <div
                        class="h-full rounded-full transition-all duration-500"
                        :class="reachedTarget ? 'bg-emerald-500' : 'bg-indigo-500'"
                        :style="`width: ${sessionProgress}%`"
                    ></div>
                </div>
                <p
                    class="mt-1.5 text-xs text-emerald-700 dark:text-emerald-300"
                    x-show="reachedTarget"
                    x-cloak
                >
                    {{ __('Target sesi tercapai! Kamu bisa istirahat sebentar.') }}
                </p>

                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 border-t border-indigo-200/70 pt-2 text-[11px] dark:border-indigo-500/20">
                    <button
                        type="button"
                        @click="toggleMute()"
                        class="font-medium text-indigo-700 hover:underline dark:text-indigo-300"
                        x-text="muted ? '🔇 Suara nonaktif' : '🔊 Suara aktif'"
                    ></button>

                    <button
                        type="button"
                        x-show="notifPermission === 'default'"
                        x-cloak
                        @click="requestNotification()"
                        class="font-medium text-indigo-700 hover:underline dark:text-indigo-300"
                    >
                        {{ __('Aktifkan notif browser') }}
                    </button>

                    <span
                        x-show="notifPermission === 'granted'"
                        x-cloak
                        class="text-emerald-700 dark:text-emerald-300"
                    >
                        {{ __('Notif browser aktif') }}
                    </span>
                </div>
            @endif
        </div>
    @else
        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
            <a href="{{ route('condition.index') }}" class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                {{ __('Cek kondisi kamu') }}
            </a>
            {{ __('untuk dapat saran durasi sesi kerja.') }}
        </p>
    @endif

    @if ($isRunningOnOtherTask && $activeTimer->task)
        <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            {{ __('Stopwatch sedang aktif di tugas') }}
            <a href="{{ route('tasks.show', $activeTimer->task) }}" class="font-semibold underline">
                {{ $activeTimer->task->title }}
            </a>.
            {{ __('Memulai di sini akan menghentikannya otomatis.') }}
        </div>
    @endif

    <div class="mt-4">
        @if ($isRunningOnThisTask)
            <form method="POST" action="{{ route('timer.stop') }}">
                @csrf
                <x-danger-button class="w-full justify-center">
                    {{ __('Berhenti') }}
                </x-danger-button>
            </form>
        @else
            <form method="POST" action="{{ route('tasks.timer.start', $task) }}">
                @csrf
                <x-primary-button class="w-full justify-center">
                    {{ __('Mulai') }}
                </x-primary-button>
            </form>
        @endif
    </div>
</section>
