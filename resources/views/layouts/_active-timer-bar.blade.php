@php
    $globalUser = auth()->user();
    $globalActiveTimer = $globalUser?->timeLogs()
        ->with('task:id,title')
        ->whereNull('ended_at')
        ->latest('started_at')
        ->first();

    $globalTargetMinutes = null;
    if ($globalActiveTimer !== null) {
        $globalLatestCondition = $globalUser->conditionLogs()
            ->latest('created_at')
            ->latest('id')
            ->first();

        if ($globalLatestCondition !== null) {
            $globalTargetMinutes = \App\Services\FuzzyMamdani::evaluate(
                energy: (float) $globalLatestCondition->energy,
                stress: (float) $globalLatestCondition->stress,
                workload: \App\Services\TaskLoad::forUser($globalUser),
            )['recommended_minutes'];
        }
    }
@endphp

@if ($globalActiveTimer && $globalActiveTimer->task)
    <div
        x-data="{
            timerId: @js($globalActiveTimer->id),
            startedAtMs: @js($globalActiveTimer->started_at->getTimestampMs()),
            targetSeconds: @js($globalTargetMinutes !== null ? $globalTargetMinutes * 60 : null),
            targetMinutes: @js($globalTargetMinutes),
            taskTitle: @js($globalActiveTimer->task->title),
            taskUrl: @js(route('tasks.show', $globalActiveTimer->task)),
            elapsedSeconds: 0,
            intervalId: null,
            showToast: false,
            muted: localStorage.getItem('dikerjain_timer_muted') === '1',
            init() {
                this.sync();
                this.intervalId = setInterval(() => this.sync(), 1000);
                window.addEventListener('storage', (e) => {
                    if (e.key === 'dikerjain_timer_muted') {
                        this.muted = e.newValue === '1';
                    }
                });
            },
            destroy() {
                if (this.intervalId) {
                    clearInterval(this.intervalId);
                }
            },
            sync() {
                this.elapsedSeconds = Math.max(0, Math.floor((Date.now() - this.startedAtMs) / 1000));
                if (this.targetSeconds !== null && this.elapsedSeconds >= this.targetSeconds) {
                    const storageKey = `dikerjain_notified_${this.timerId}`;
                    if (localStorage.getItem(storageKey) !== '1') {
                        localStorage.setItem(storageKey, '1');
                        this.triggerTargetReached();
                    }
                }
            },
            toggleMute() {
                this.muted = !this.muted;
                localStorage.setItem('dikerjain_timer_muted', this.muted ? '1' : '0');
                if (!this.muted) {
                    this.playChime();
                }
            },
            playChime() {
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) {
                        return;
                    }
                    const ctx = new AudioCtx();
                    const playTone = (freq, offset, duration) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, ctx.currentTime + offset);
                        gain.gain.setValueAtTime(0.001, ctx.currentTime + offset);
                        gain.gain.exponentialRampToValueAtTime(0.18, ctx.currentTime + offset + 0.03);
                        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + offset + duration);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(ctx.currentTime + offset);
                        osc.stop(ctx.currentTime + offset + duration);
                    };
                    playTone(587.33, 0, 0.35);
                    playTone(880.0, 0.22, 0.55);
                } catch (e) {}
            },
            triggerTargetReached() {
                this.showToast = true;
                if (!this.muted) {
                    this.playChime();
                }
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('Target sesi tercapai!', {
                        body: `Kamu sudah fokus mengerjakan '${this.taskTitle}' selama ${this.targetMinutes} menit. Saatnya istirahat sebentar.`,
                    });
                }
            },
            format(sec) {
                const s = Math.max(0, Math.floor(sec));
                const h = Math.floor(s / 3600);
                const m = Math.floor((s % 3600) / 60);
                const r = s % 60;
                return [h, m, r].map((v) => String(v).padStart(2, '0')).join(':');
            },
            get progressPct() {
                if (!this.targetSeconds || this.targetSeconds <= 0) {
                    return 0;
                }
                return Math.min(100, Math.round((this.elapsedSeconds / this.targetSeconds) * 100));
            },
            get reachedTarget() {
                return this.targetSeconds !== null && this.elapsedSeconds >= this.targetSeconds;
            },
        }"
    >
        <!-- Global Running Stopwatch Bar -->
        <div class="border-b border-light-success/30 bg-light-success-container/60 px-gutter-md py-2.5 backdrop-blur-sm dark:border-dark-success/30 dark:bg-dark-success-container/35 md:px-gutter-lg">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex min-w-0 items-center gap-gutter-sm">
                    <span class="relative flex h-2.5 w-2.5 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-light-success opacity-75 dark:bg-dark-success"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-light-success dark:bg-dark-success"></span>
                    </span>

                    <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">timer</span>

                    <a
                        :href="taskUrl"
                        class="truncate font-body text-body-md font-semibold text-light-on-surface hover:underline dark:text-dark-on-surface"
                        x-text="taskTitle"
                    ></a>

                    <span
                        class="rounded-md bg-light-surface-container-lowest/80 px-2.5 py-0.5 font-mono text-mono-sm font-bold tabular-nums text-light-on-surface dark:bg-dark-surface-container-low/90 dark:text-dark-on-surface"
                        x-text="format(elapsedSeconds)"
                    ></span>

                    <template x-if="targetMinutes !== null">
                        <span
                            class="hidden items-center gap-1.5 rounded-full px-2.5 py-0.5 font-label text-label-sm sm:inline-flex"
                            :class="reachedTarget
                                ? 'bg-light-success text-white dark:bg-dark-success dark:text-dark-surface-dim'
                                : 'bg-light-surface-container/80 text-light-on-surface-variant dark:bg-dark-surface-container/80 dark:text-dark-on-surface-variant'"
                        >
                            <span x-text="reachedTarget ? 'Target tercapai!' : `Target ${targetMinutes}m (${progressPct}%)`"></span>
                        </span>
                    </template>
                </div>

                <div class="flex items-center gap-gutter-sm">
                    <button
                        type="button"
                        @click="toggleMute()"
                        :title="muted ? 'Aktifkan suara' : 'Bisukan suara'"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container/80 text-light-on-surface-variant transition hover:text-light-on-surface dark:border-dark-outline-variant dark:bg-dark-surface-container/80 dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface"
                    >
                        <span class="material-symbols-outlined text-title-md" x-text="muted ? 'volume_off' : 'volume_up'"></span>
                    </button>

                    <a
                        :href="taskUrl"
                        class="hidden rounded-full border border-light-outline-variant bg-light-surface-container/80 px-3 py-1 font-label text-label-sm text-light-on-surface transition hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container/80 dark:text-dark-on-surface sm:inline-flex"
                    >
                        {{ __('Lihat Tugas') }}
                    </a>

                    <form method="POST" action="{{ route('timer.stop') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1 rounded-full bg-light-error px-3 py-1 font-label text-label-sm text-light-on-error transition hover:opacity-90 dark:bg-dark-error dark:text-dark-on-error"
                        >
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">stop_circle</span>
                            {{ __('Berhenti') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Aesthetic Target-Reached Floating Toast -->
        <div
            x-show="showToast"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-95"
            class="fixed bottom-5 right-5 z-50 w-full max-w-sm overflow-hidden rounded-2xl border border-light-success/40 bg-light-surface-container/95 p-4 shadow-2xl backdrop-blur-md dark:border-dark-success/40 dark:bg-dark-surface-container-high/95"
            role="status"
            aria-live="polite"
        >
            <div class="flex items-start gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-light-success-container p-0.5 ring-1 ring-light-success/30 dark:bg-dark-success-container dark:ring-dark-success/30">
                    <x-mascot name="biawak_helmet_portrait" class="h-10 w-10 object-contain" />
                </div>

                <div class="min-w-0 flex-1">
                    <p class="font-headline text-title-sm font-semibold text-light-on-surface dark:text-dark-on-surface">
                        {{ __('Target sesi tercapai!') }}
                    </p>
                    <p class="mt-0.5 font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Kamu sudah fokus <span class="font-semibold text-light-on-surface dark:text-dark-on-surface" x-text="`${targetMinutes} menit`"></span> di
                        <span class="font-semibold text-light-on-surface dark:text-dark-on-surface" x-text="taskTitle"></span>. Saatnya istirahat sebentar!
                    </p>

                    <div class="mt-3 flex items-center gap-2">
                        <a
                            :href="taskUrl"
                            class="inline-flex items-center rounded-full bg-light-success px-3 py-1 font-label text-label-sm text-white transition hover:opacity-90 dark:bg-dark-success dark:text-dark-surface-dim"
                        >
                            {{ __('Buka Tugas') }}
                        </a>
                        <button
                            type="button"
                            @click="showToast = false"
                            class="inline-flex items-center rounded-full border border-light-outline-variant px-3 py-1 font-label text-label-sm text-light-on-surface-variant transition hover:bg-light-surface-container-low dark:border-dark-outline-variant dark:text-dark-on-surface-variant"
                        >
                            {{ __('Tutup') }}
                        </button>
                    </div>
                </div>

                <button
                    type="button"
                    @click="showToast = false"
                    class="rounded-full p-1 text-light-on-surface-variant transition hover:bg-light-surface-container-low dark:text-dark-on-surface-variant"
                    aria-label="Tutup notifikasi"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
        </div>
    </div>
@endif
