<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                {{ __('Kondisi Kamu') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Cek kesiapan kerja berdasarkan energi, stres, dan beban tugas aktifmu menggunakan Fuzzy Logic Mamdani.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Form Input Kondisi -->
                <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg dark:border-white/10 dark:bg-gray-900">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Cek Kondisi Sekarang
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Geser skala 1–10 sesuai kondisi yang kamu rasakan saat ini.
                        </p>

                        <!-- Beban Tugas Otomatis -->
                        <div class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-800/60">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Beban Tugas Saat Ini (otomatis)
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
                                Dihitung otomatis dari kuadran & deadline tugas aktif milikmu.
                            </p>
                        </div>

                        <form
                            method="POST"
                            action="{{ route('condition.store') }}"
                            class="mt-6 space-y-6"
                            x-data="{
                                energy: {{ (int) old('energy', $latestLog?->energy ?? 5) }},
                                stress: {{ (int) old('stress', $latestLog?->stress ?? 5) }},
                            }"
                        >
                            @csrf

                            <div>
                                <div class="flex items-center justify-between">
                                    <x-input-label for="energy" :value="__('Energi (1–10)')" />
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100" x-text="energy"></span>
                                </div>
                                <input
                                    id="energy"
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
                                    <x-input-label for="stress" :value="__('Stres (1–10)')" />
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100" x-text="stress"></span>
                                </div>
                                <input
                                    id="stress"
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

                            <div class="pt-2">
                                <x-primary-button class="w-full justify-center">
                                    {{ __('Hitung & Simpan Kondisi') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Hasil Terakhir -->
                <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg dark:border-white/10 dark:bg-gray-900">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Hasil Kesiapan Kerja
                        </h3>

                        @if ($latestLog)
                            @php
                                $score = (float) $latestLog->score;
                                $badgeClasses = match (true) {
                                    $score < 40 => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                                    $score < 70 => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                                    default => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
                                };
                            @endphp

                            <div class="mt-6 text-center">
                                <p class="text-5xl font-bold tracking-tight text-gray-900 dark:text-gray-100">
                                    {{ number_format($score, 2) }}
                                </p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Skor Kesiapan (0–100)
                                </p>
                                <span class="mt-3 inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $badgeClasses }}">
                                    {{ $latestLog->label }}
                                </span>
                            </div>

                            @if ($recommendedMinutes !== null)
                                <div class="mt-5 flex items-center justify-between rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-3 dark:border-indigo-500/30 dark:bg-indigo-500/10">
                                    <span class="text-sm font-medium text-indigo-800 dark:text-indigo-200">
                                        Rekomendasi Durasi Kerja
                                    </span>
                                    <span class="text-lg font-bold text-indigo-700 dark:text-indigo-300">
                                        {{ $recommendedMinutes }} menit
                                    </span>
                                </div>
                            @endif

                            @if ($latestAdvice)
                                <div class="mt-6 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-800/60">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Saran
                                    </p>
                                    <p class="mt-1 text-sm text-gray-800 dark:text-gray-200">
                                        {{ $latestAdvice }}
                                    </p>
                                </div>
                            @endif

                            <dl class="mt-6 grid grid-cols-3 gap-3 text-center">
                                <div class="rounded-lg border border-gray-200 p-3 dark:border-white/10">
                                    <dt class="text-xs text-gray-500 dark:text-gray-400">Energi</dt>
                                    <dd class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ $latestLog->energy }}/10</dd>
                                </div>
                                <div class="rounded-lg border border-gray-200 p-3 dark:border-white/10">
                                    <dt class="text-xs text-gray-500 dark:text-gray-400">Stres</dt>
                                    <dd class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ $latestLog->stress }}/10</dd>
                                </div>
                                <div class="rounded-lg border border-gray-200 p-3 dark:border-white/10">
                                    <dt class="text-xs text-gray-500 dark:text-gray-400">Beban</dt>
                                    <dd class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ number_format((float) $latestLog->workload, 1) }}/10</dd>
                                </div>
                            </dl>

                            @if ($latestLog->created_at)
                                <p class="mt-4 text-center text-xs text-gray-500 dark:text-gray-400">
                                    Terakhir dicek {{ $latestLog->created_at->diffForHumans() }}
                                </p>
                            @endif
                        @else
                            <div class="mt-10 text-center">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Belum ada catatan kondisi. Isi form di samping untuk melihat skor kesiapan kerja kamu.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Riwayat Cek Kondisi -->
            <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg dark:border-white/10 dark:bg-gray-900">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        Riwayat Terakhir
                    </h3>

                    @if ($history->isNotEmpty())
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        <th class="py-2 pe-4">Waktu</th>
                                        <th class="py-2 px-4">Energi</th>
                                        <th class="py-2 px-4">Stres</th>
                                        <th class="py-2 px-4">Beban</th>
                                        <th class="py-2 px-4">Skor</th>
                                        <th class="py-2 ps-4">Label</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                                    @foreach ($history as $log)
                                        <tr class="text-gray-800 dark:text-gray-200">
                                            <td class="whitespace-nowrap py-3 pe-4 text-gray-600 dark:text-gray-400">
                                                {{ $log->created_at?->format('d M Y, H:i') }}
                                            </td>
                                            <td class="py-3 px-4">{{ $log->energy }}/10</td>
                                            <td class="py-3 px-4">{{ $log->stress }}/10</td>
                                            <td class="py-3 px-4">{{ number_format((float) $log->workload, 1) }}/10</td>
                                            <td class="py-3 px-4 font-semibold">{{ number_format((float) $log->score, 2) }}</td>
                                            <td class="py-3 ps-4">{{ $log->label }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                            Riwayat akan muncul setelah kamu melakukan pengecekan kondisi pertama.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
