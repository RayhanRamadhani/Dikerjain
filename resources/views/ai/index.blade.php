<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                    {{ __('Asisten AI') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Ceritakan tugas yang kamu punya. AI akan memecahnya jadi subtugas, menentukan prioritas, dan menyiapkan daftar yang bisa langsung ditambahkan.
                </p>
            </div>

            @if ($draft)
                <form method="POST" action="{{ route('ai.clear') }}">
                    @csrf

                    <x-secondary-button type="submit">
                        {{ __('Bersihkan') }}
                    </x-secondary-button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                    {{ session('error') }}
                </div>
            @endif

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Ceritakan tugasmu') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Tulis tugas yang kamu punya, termasuk rincian atau tenggatnya. AI akan memecah dan mengurutkan prioritasnya.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('ai.plan') }}"
                    class="mt-5 space-y-4"
                    x-data="{ loading: false }"
                    @submit="loading = true"
                >
                    @csrf

                    <div>
                        <label for="description" class="sr-only">{{ __('Deskripsi tugas') }}</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                            maxlength="5000"
                            required
                            class="block w-full rounded-md border-gray-300 bg-white text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-60 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder:text-gray-500"
                            placeholder="{{ __('Contoh: Besok aku harus kirim laporan bulanan. Aku juga perlu belajar fuzzy untuk tugas besar minggu depan, dan cek email klien.') }}"
                            x-bind:disabled="loading"
                        >{{ old('description', $draft['source'] ?? '') }}</textarea>

                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50/70 p-3 dark:border-white/10 dark:bg-gray-800/40">
                        <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                            {{ __('Contoh') }}
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                            {{ __('"Besok aku harus kirim laporan bulanan. Aku juga perlu belajar fuzzy untuk tugas besar minggu depan, dan cek email klien."') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ __('AI hanya membuat draft. Tidak ada tugas yang disimpan sampai kamu klik tambahkan.') }}
                        </p>

                        <x-primary-button type="submit" x-bind:disabled="loading">
                            <span x-show="!loading">{{ __('Rencanakan dengan AI') }}</span>
                            <span x-show="loading" x-cloak>{{ __('Menyusun rencana...') }}</span>
                        </x-primary-button>
                    </div>
                </form>
            </section>

            @if ($draft)
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <div class="rounded-xl border border-indigo-200 bg-indigo-50/70 p-4 dark:border-indigo-500/30 dark:bg-indigo-500/10">
                        <p class="text-[11px] font-semibold uppercase tracking-widest text-indigo-700 dark:text-indigo-300">
                            {{ __('Ringkasan AI') }}
                        </p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-indigo-900 dark:text-indigo-100">
                            {{ $draft['summary'] }}
                        </p>
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ __('Rencana prioritas') }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ __('Diurutkan dari yang paling perlu dikerjakan.') }}
                                </p>
                            </div>

                            <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-semibold text-gray-600 dark:border-white/10 dark:bg-gray-800/70 dark:text-gray-300">
                                {{ count($draft['tasks']) }} {{ __('tugas') }}
                            </span>
                        </div>

                        <div class="mt-4 space-y-4">
                            @foreach ($draft['tasks'] as $index => $task)
                                <article class="rounded-xl border border-gray-200 bg-slate-50/60 p-4 dark:border-white/10 dark:bg-gray-900/60">
                                    <div class="flex gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-indigo-700 shadow-sm dark:bg-gray-800 dark:text-indigo-300">
                                            {{ $index + 1 }}
                                        </span>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-start justify-between gap-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ $task['title'] }}
                                                    </h4>
                                                    <x-quadrant-badge :quadrant="$task['quadrant']" />
                                                </div>

                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $task['deadline'] ? \Illuminate\Support\Carbon::parse($task['deadline'])->format('d M Y, H:i') : __('Tanpa tenggat') }}
                                                </span>
                                            </div>

                                            @if ($task['description'])
                                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                                                    {{ $task['description'] }}
                                                </p>
                                            @endif

                                            <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                                <span class="font-medium text-gray-700 dark:text-gray-300">{{ __('Alasan prioritas:') }}</span>
                                                {{ $task['reason'] }}
                                            </p>

                                            @if (count($task['subtasks']) > 0)
                                                <div class="mt-3 border-t border-gray-200 pt-3 dark:border-white/10">
                                                    <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                                                        {{ __('Subtugas') }}
                                                    </p>

                                                    <ul class="mt-2 space-y-1.5">
                                                        @foreach ($task['subtasks'] as $subtask)
                                                            <li class="flex flex-wrap items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gray-400 dark:bg-gray-500"></span>
                                                                <span>{{ $subtask['title'] }}</span>
                                                                <x-quadrant-badge :quadrant="$subtask['quadrant']" class="ms-auto" />
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 dark:border-white/10 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ __('Tugas baru akan dibuat dengan status Belum. Kamu bisa edit setelah ditambahkan.') }}
                        </p>

                        <form
                            method="POST"
                            action="{{ route('ai.tasks.store') }}"
                            x-data="{ loading: false }"
                            @submit="loading = true"
                        >
                            @csrf

                            <x-primary-button type="submit" x-bind:disabled="loading">
                                <span x-show="!loading">{{ __('Tambahkan ke list tugas') }}</span>
                                <span x-show="loading" x-cloak>{{ __('Menambahkan...') }}</span>
                            </x-primary-button>
                        </form>
                    </div>
                </section>
            @else
                <div class="rounded-xl border border-dashed border-gray-300 p-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ __('Belum ada rencana. Ceritakan tugasmu di atas, lalu klik "Rencanakan dengan AI".') }}
                    </p>
                </div>
            @endif

            <p class="text-center text-xs text-gray-500 dark:text-gray-400">
                {{ __('AI memakai kondisi terakhirmu sebagai konteks. Rencana bisa kurang tepat, jadi cek dulu sebelum ditambahkan.') }}
            </p>
        </div>
    </div>
</x-app-layout>
