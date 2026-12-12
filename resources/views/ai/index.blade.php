<x-app-layout>
    <div class="flex min-h-[calc(100vh-4rem)] w-full flex-col bg-gray-50 dark:bg-gray-950 lg:h-[calc(100vh-4rem)] lg:min-h-0 lg:flex-row lg:overflow-hidden">
        <div class="flex min-h-0 flex-1 flex-col bg-gray-50 dark:bg-gray-950">
            <header class="flex shrink-0 items-center justify-between gap-3 border-b border-gray-200 px-4 py-3 dark:border-white/10 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-violet-600 text-white dark:bg-violet-500">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                        </svg>
                    </span>

                    <div class="min-w-0">
                        <h1 class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Asisten AI') }}
                        </h1>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                            @if ($conversation?->title)
                                {{ $conversation->title }}
                            @else
                                {{ __('Ceritakan tugasmu, AI akan menyusun prioritasnya.') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    @if ($conversations->isNotEmpty())
                        <x-dropdown align="right" width="w-72">
                            <x-slot name="trigger">
                                <x-secondary-button type="button">
                                    {{ __('Riwayat') }}
                                </x-secondary-button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="border-b border-gray-100 p-1 dark:border-white/10">
                                    <form method="POST" action="{{ route('ai.conversations.store') }}">
                                        @csrf

                                        <button type="submit" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-start text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            {{ __('Obrolan baru') }}
                                        </button>
                                    </form>
                                </div>

                                <div class="max-h-72 overflow-y-auto p-1">
                                    @foreach ($conversations as $item)
                                        <a href="{{ route('ai.conversations.show', $item) }}" class="block rounded-md px-3 py-2 transition {{ $item->is($conversation) ? 'bg-violet-50 text-violet-700 dark:bg-violet-500/10 dark:text-violet-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' }}">
                                            <span class="block truncate text-sm font-medium">
                                                {{ $item->title ?: __('Obrolan baru') }}
                                            </span>
                                            <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">
                                                {{ $item->updated_at?->diffForHumans() }}
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            </x-slot>
                        </x-dropdown>
                    @endif

                    @if ($draft)
                        <form method="POST" action="{{ route('ai.clear') }}">
                            @csrf

                            <x-secondary-button type="submit">
                                {{ __('Batalkan') }}
                            </x-secondary-button>
                        </form>
                    @endif
                </div>
            </header>

            @if (session('status'))
                <div class="shrink-0 border-b border-emerald-200 bg-emerald-50 px-4 py-2 text-center text-xs text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300 sm:px-6">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="shrink-0 border-b border-amber-200 bg-amber-50 px-4 py-2 text-center text-xs text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300 sm:px-6">
                    {{ session('error') }}
                </div>
            @endif

            <div
                class="flex-1 overflow-y-auto"
                x-data
                x-init="$el.scrollTop = $el.scrollHeight"
            >
                @if ($messages->isNotEmpty())
                    <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6">
                        @foreach ($messages as $message)
                            @if ($message->role === 'user')
                                <div class="flex items-start justify-end gap-3">
                                    <div class="flex max-w-[85%] flex-col items-end">
                                        <p class="mb-1 text-xs font-medium text-gray-500 dark:text-gray-400">
                                            {{ auth()->user()->name }}
                                        </p>

                                        <div class="whitespace-pre-line rounded-2xl rounded-tr-md bg-indigo-600 px-4 py-3 text-sm leading-relaxed text-white shadow-sm">
                                            {{ $message->content }}
                                        </div>
                                    </div>

                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-semibold text-white dark:bg-indigo-500">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                </div>
                            @else
                                <div class="flex items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-violet-600 text-white dark:bg-violet-500">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                                        </svg>
                                    </span>

                                    <div class="min-w-0 max-w-[85%]">
                                        <p class="mb-1 text-xs font-medium text-gray-500 dark:text-gray-400">
                                            {{ __('Asisten AI') }}
                                        </p>

                                        <div class="whitespace-pre-line rounded-2xl rounded-tl-md border border-gray-200 bg-white p-4 text-sm leading-relaxed text-gray-700 shadow-sm dark:border-white/10 dark:bg-gray-900 dark:text-gray-300">
                                            {{ $message->content }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="flex min-h-[60vh] items-center justify-center px-4 py-10 lg:min-h-full">
                        <div class="w-full max-w-2xl text-center">
                            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-600/10 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300">
                                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                                </svg>
                            </span>

                            <h2 class="mt-5 text-2xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">
                                {{ __('Ada tugas apa hari ini?') }}
                            </h2>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                {{ __('Ceritakan tugasmu, termasuk rincian atau tenggatnya. AI akan memecahnya menjadi subtugas dan menyusun prioritas.') }}
                            </p>

                            <div class="mt-7 text-left">
                                <x-ai-prompt :rows="2" />
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            @if ($messages->isNotEmpty())
                <div class="shrink-0 border-t border-gray-200 px-4 py-3 dark:border-white/10 sm:px-6">
                    <div class="mx-auto max-w-3xl">
                        <x-ai-prompt :rows="2" />
                    </div>
                </div>
            @endif
        </div>

        @if ($draft)
            <aside class="w-full shrink-0 border-t border-gray-200 bg-white dark:border-white/10 dark:bg-gray-900 lg:flex lg:h-full lg:w-[22rem] lg:min-h-0 lg:flex-col lg:overflow-hidden lg:rounded-l-3xl lg:border-l lg:border-t-0 xl:w-[26rem]">
                <div class="shrink-0 border-b border-gray-200 px-5 py-4 dark:border-white/10">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                {{ __('Rencana prioritas') }}
                            </h2>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Diurutkan dari yang paling perlu dikerjakan.') }}
                            </p>
                        </div>

                        <span class="inline-flex shrink-0 items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-semibold text-gray-600 dark:border-white/10 dark:bg-gray-800/70 dark:text-gray-300">
                            {{ count($draft['tasks']) }} {{ __('tugas') }}
                        </span>
                    </div>
                </div>

                <div class="min-h-0 flex-1 space-y-3 overflow-y-auto p-5">
                    @foreach ($draft['tasks'] as $index => $task)
                        <article class="rounded-xl border border-gray-200 bg-slate-50/60 p-4 dark:border-white/10 dark:bg-gray-900/60">
                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-indigo-700 shadow-sm dark:bg-gray-800 dark:text-indigo-300">
                                    {{ $index + 1 }}
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                                {{ $task['title'] }}
                                            </h3>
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

                <div class="shrink-0 border-t border-gray-200 p-4 dark:border-white/10 sm:p-5">
                    <form
                        method="POST"
                        action="{{ route('ai.tasks.store') }}"
                        x-data="{ saving: false }"
                        @submit="saving = true"
                    >
                        @csrf

                        <x-primary-button type="submit" x-bind:disabled="saving" class="w-full justify-center py-2.5">
                            <span x-show="!saving">{{ __('Tambahkan ke list tugas') }}</span>
                            <span x-show="saving" x-cloak>{{ __('Menambahkan...') }}</span>
                        </x-primary-button>
                    </form>

                    <p class="mt-2 text-center text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Tugas baru akan dibuat dengan status Belum. Kamu bisa edit setelah ditambahkan.') }}
                    </p>
                </div>
            </aside>
        @endif
    </div>
</x-app-layout>
