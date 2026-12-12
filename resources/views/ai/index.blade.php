<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                    {{ __('Asisten AI') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Minta AI mengurutkan prioritas atau tanya soal tugasmu. AI hanya memberi saran dan tidak mengubah data tugas.
                </p>
            </div>

            @if (! empty($chatHistory) || ! empty($sortedTasks))
                <form method="POST" action="{{ route('ai.clear') }}">
                    @csrf

                    <x-secondary-button type="submit">
                        {{ __('Bersihkan riwayat') }}
                    </x-secondary-button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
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

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Sortir Cerdas -->
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Sortir Cerdas') }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                AI akan membaca kuadran, deadline, progres subtugas, dan kondisi terakhirmu.
                            </p>
                        </div>

                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-semibold text-gray-600 dark:border-white/10 dark:bg-gray-800/70 dark:text-gray-300">
                            {{ $activeTaskCount }} {{ __('tugas aktif') }}
                        </span>
                    </div>

                    @if ($activeTaskCount > 0)
                        <form
                            method="POST"
                            action="{{ route('ai.sort') }}"
                            class="mt-6"
                            x-data="{ loading: false }"
                            @submit="loading = true"
                        >
                            @csrf

                            <x-primary-button class="w-full justify-center" x-bind:disabled="loading">
                                <span x-show="!loading">{{ __('Urutkan pakai AI') }}</span>
                                <span x-show="loading" x-cloak>{{ __('Mengurutkan...') }}</span>
                            </x-primary-button>
                        </form>
                    @else
                        <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-5 text-center dark:border-gray-700">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Belum ada tugas aktif. Tambahkan tugas dulu agar bisa diurutkan AI.') }}
                            </p>
                        </div>
                    @endif

                    @if (! empty($sortedTasks))
                        <div class="mt-6">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400">
                                    {{ __('Urutan prioritas') }}
                                </p>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ count($sortedTasks) }} {{ __('tugas') }}
                                </span>
                            </div>

                            <ol class="mt-3 space-y-3">
                                @foreach ($sortedTasks as $index => $item)
                                    <li class="flex gap-3 rounded-lg border border-gray-200 bg-gray-50/70 p-3 dark:border-white/10 dark:bg-gray-800/40">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300">
                                            {{ $index + 1 }}
                                        </span>

                                        <div class="min-w-0 flex-1">
                                            <a
                                                href="{{ route('tasks.show', $item['id']) }}"
                                                class="text-sm font-semibold text-gray-900 transition hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-gray-100 dark:hover:text-indigo-300"
                                            >
                                                {{ $item['title'] }}
                                            </a>
                                            <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                                {{ $item['reason'] }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @elseif ($activeTaskCount > 0)
                        <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-6 text-center dark:border-gray-700">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Belum ada hasil. Klik "Urutkan pakai AI" untuk melihat prioritas dari AI.') }}
                            </p>
                        </div>
                    @endif
                </section>

                <!-- Tanya Jawab -->
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Tanya Jawab') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Tanya soal prioritas, cara memecah tugas, atau rencana kerja hari ini.
                        </p>
                    </div>

                    <div
                        x-data
                        x-init="$nextTick(() => $el.scrollTop = $el.scrollHeight)"
                        class="mt-4 max-h-96 min-h-[16rem] space-y-3 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50/60 p-4 dark:border-white/10 dark:bg-gray-950/40"
                    >
                        @forelse ($chatHistory as $message)
                            @php($isUser = ($message['role'] ?? '') === 'user')

                            <div class="flex {{ $isUser ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed {{ $isUser ? 'bg-indigo-600 text-white' : 'border border-gray-200 bg-white text-gray-800 dark:border-white/10 dark:bg-gray-800 dark:text-gray-200' }}">
                                    <p class="whitespace-pre-line">{{ $message['content'] ?? '' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="flex min-h-[14rem] items-center justify-center text-center">
                                <p class="max-w-xs text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('Belum ada percakapan. Coba tanya: "Tugas mana yang sebaiknya aku kerjakan dulu hari ini?"') }}
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <form
                        method="POST"
                        action="{{ route('ai.ask') }}"
                        class="mt-4 space-y-3"
                        x-data="{ loading: false }"
                        @submit="loading = true"
                    >
                        @csrf

                        <div>
                            <label for="question" class="sr-only">{{ __('Pertanyaan') }}</label>
                            <textarea
                                id="question"
                                name="question"
                                rows="3"
                                maxlength="1000"
                                required
                                class="block w-full rounded-md border-gray-300 bg-white text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder:text-gray-500"
                                placeholder="{{ __('Contoh: Tugas mana yang sebaiknya aku kerjakan dulu hari ini?') }}"
                            >{{ old('question') }}</textarea>

                            <x-input-error :messages="$errors->get('question')" class="mt-2" />
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Riwayat hanya tersimpan di sesi browser ini.') }}
                            </p>

                            <x-primary-button type="submit" x-bind:disabled="loading">
                                <span x-show="!loading">{{ __('Kirim') }}</span>
                                <span x-show="loading" x-cloak>{{ __('Mengirim...') }}</span>
                            </x-primary-button>
                        </div>
                    </form>
                </section>
            </div>

            <p class="text-center text-xs text-gray-500 dark:text-gray-400">
                {{ __('AI memakai tugas aktif dan kondisi terakhirmu sebagai konteks. Hasil AI bisa saja kurang tepat, jadi tetap cek prioritasmu sendiri.') }}
            </p>
        </div>
    </div>
</x-app-layout>
