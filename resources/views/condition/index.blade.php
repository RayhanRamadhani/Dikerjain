<x-app-layout>
    <div class="mx-auto flex max-w-5xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
        <header class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">
                {{ __('Kondisi Kamu') }}
            </h1>
            <p class="max-w-prose font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ __('Cek kesiapan kerja berdasarkan energi, stres, dan beban tugas aktifmu menggunakan Fuzzy Logic Mamdani.') }}
            </p>
        </header>

        @if (session('status'))
            <div class="rounded-lg border border-light-success/30 bg-light-success-container px-gutter-md py-3 font-body text-body-sm text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-2">
            <!-- Left: Cek Kondisi Sekarang -->
            <article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
                <div class="flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-xs">
                        <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Cek Kondisi Sekarang') }}
                        </h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Geser skala 1–10 sesuai kondisi yang kamu rasakan saat ini.') }}
                        </p>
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

                    <form
                        method="POST"
                        action="{{ route('condition.store') }}"
                        class="flex flex-col gap-gutter-lg"
                        x-data="{
                            energy: {{ (int) old('energy', $latestLog?->energy ?? 5) }},
                            stress: {{ (int) old('stress', $latestLog?->stress ?? 5) }},
                        }"
                    >
                        @csrf

                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <label for="energy" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Energi (1–10)') }}</label>
                                <span class="font-mono text-mono-md tabular-nums text-light-success dark:text-dark-success" x-text="energy"></span>
                            </div>
                            <input
                                id="energy"
                                name="energy"
                                type="range"
                                min="1"
                                max="10"
                                step="1"
                                x-model.number="energy"
                                class="h-2 w-full cursor-pointer accent-light-success dark:accent-dark-success"
                            >
                            <div class="flex justify-between font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                <span>1 ({{ __('Lelah') }})</span>
                                <span>5 ({{ __('Cukup') }})</span>
                                <span>10 ({{ __('Segar') }})</span>
                            </div>
                            <x-input-error :messages="$errors->get('energy')" />
                        </div>

                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <label for="stress" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Stres (1–10)') }}</label>
                                <span class="font-mono text-mono-md tabular-nums text-light-error dark:text-dark-error" x-text="stress"></span>
                            </div>
                            <input
                                id="stress"
                                name="stress"
                                type="range"
                                min="1"
                                max="10"
                                step="1"
                                x-model.number="stress"
                                class="h-2 w-full cursor-pointer accent-light-error dark:accent-dark-error"
                            >
                            <div class="flex justify-between font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                <span>1 ({{ __('Tenang') }})</span>
                                <span>5 ({{ __('Sedang') }})</span>
                                <span>10 ({{ __('Tinggi') }})</span>
                            </div>
                            <x-input-error :messages="$errors->get('stress')" />
                        </div>

                        <x-primary-button class="w-full">
                            {{ __('Hitung & Simpan Kondisi') }}
                        </x-primary-button>
                    </form>
                </div>
            </article>

            <!-- Right: Hasil Kesiapan Kerja -->
            <article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
                @if ($latestLog)
                    @php
                        $score = (float) $latestLog->score;
                        $badgeClasses = match (true) {
                            $score < 40 => 'bg-light-error-container text-light-on-error-container dark:bg-dark-error-container dark:text-dark-on-error-container',
                            $score < 70 => 'bg-light-warning-container text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container',
                            default => 'bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container',
                        };
                    @endphp

                    <div class="flex flex-col gap-gutter-lg">
                        <header class="flex items-center justify-between gap-gutter-sm">
                            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                                {{ __('Hasil Kesiapan Kerja') }}
                            </h2>
                            <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full px-3 py-1 font-label text-label-md {{ $badgeClasses }}">
                                {{ $latestLog->label }}
                            </span>
                        </header>

                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ __('Skor Kesiapan (0–100)') }}
                            </span>
                            <span class="font-display text-display-lg tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                {{ number_format($score, 2) }}
                            </span>
                        </div>

                        @if ($recommendedMinutes !== null)
                            <div class="flex items-center justify-between gap-gutter-sm rounded-md border border-light-primary/20 bg-light-primary-container/50 p-gutter-md dark:border-dark-primary/20 dark:bg-dark-surface-container-high">
                                <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                                    {{ __('Rekomendasi Durasi Kerja') }}
                                </span>
                                <span class="font-title text-title-lg tabular-nums text-light-primary dark:text-dark-primary">
                                    {{ $recommendedMinutes }} {{ __('menit') }}
                                </span>
                            </div>
                        @endif

                        @if ($latestAdvice)
                            <div class="flex flex-col gap-gutter-xs rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                                <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ __('Saran') }}
                                </span>
                                <p class="text-pretty font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ $latestAdvice }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-md dark:border-dark-outline-variant">
                        <dl class="grid grid-cols-3 gap-gutter-sm text-center">
                            <div class="flex flex-col rounded-md bg-light-surface-container-low p-gutter-sm dark:bg-dark-surface-container-low">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Energi') }}</dt>
                                <dd class="font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ $latestLog->energy }}/10</dd>
                            </div>
                            <div class="flex flex-col rounded-md bg-light-surface-container-low p-gutter-sm dark:bg-dark-surface-container-low">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Stres') }}</dt>
                                <dd class="font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ $latestLog->stress }}/10</dd>
                            </div>
                            <div class="flex flex-col rounded-md bg-light-surface-container-low p-gutter-sm dark:bg-dark-surface-container-low">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Beban') }}</dt>
                                <dd class="font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ number_format((float) $latestLog->workload, 1) }}/10</dd>
                            </div>
                        </dl>

                        @if ($latestLog->created_at)
                            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ __('Terakhir dicek') }} {{ $latestLog->created_at->diffForHumans() }}.
                            </p>
                        @endif
                    </div>
                @else
                    <div class="flex h-full flex-col items-center justify-center gap-gutter-md py-gutter-xl text-center">
                        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-light-primary-container text-light-primary dark:bg-dark-surface-container-high dark:text-dark-primary">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">monitoring</span>
                        </span>
                        <p class="max-w-xs font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Belum ada catatan kondisi. Isi form di samping untuk melihat skor kesiapan kerja kamu.') }}
                        </p>
                    </div>
                @endif
            </article>
        </div>

        <!-- Riwayat Terakhir -->
        <section class="flex flex-col gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                {{ __('Riwayat Terakhir') }}
            </h2>

            @if ($history->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[540px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant">
                                <th class="py-3 pr-4 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Waktu') }}</th>
                                <th class="px-4 py-3 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Energi') }}</th>
                                <th class="px-4 py-3 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Stres') }}</th>
                                <th class="px-4 py-3 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Beban') }}</th>
                                <th class="px-4 py-3 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Skor') }}</th>
                                <th class="py-3 pl-4 font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ __('Label') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant/60 dark:divide-dark-outline-variant/60">
                            @foreach ($history as $log)
                                @php
                                    $historyScore = (float) $log->score;
                                    $historyBadgeClasses = match (true) {
                                        $historyScore < 40 => 'bg-light-error-container text-light-on-error-container dark:bg-dark-error-container dark:text-dark-on-error-container',
                                        $historyScore < 70 => 'bg-light-warning-container text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container',
                                        default => 'bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container',
                                    };
                                @endphp
                                <tr>
                                    <td class="whitespace-nowrap py-3.5 pr-4 font-body text-body-md tabular-nums text-light-on-surface dark:text-dark-on-surface">
                                        {{ $log->created_at?->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ $log->energy }}/10</td>
                                    <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ $log->stress }}/10</td>
                                    <td class="px-4 py-3.5 font-mono text-mono-md tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ number_format((float) $log->workload, 1) }}/10</td>
                                    <td class="px-4 py-3.5 font-mono text-mono-md font-semibold tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ number_format($historyScore, 2) }}</td>
                                    <td class="py-3.5 pl-4">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $historyBadgeClasses }}">
                                            {{ $log->label }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Riwayat akan muncul setelah kamu melakukan pengecekan kondisi pertama.') }}
                </p>
            @endif
        </section>
    </div>
</x-app-layout>
