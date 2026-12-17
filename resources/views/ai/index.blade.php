<x-app-layout>
    <div class="flex min-h-[calc(100vh-4rem)] w-full flex-col bg-light-background dark:bg-dark-background lg:h-[calc(100vh-4rem)] lg:min-h-0 lg:flex-row lg:overflow-hidden">
        <!-- Left: Chat Column -->
        <section class="flex min-h-0 flex-1 flex-col bg-light-background dark:bg-dark-background">
            <!-- Chat Header -->
            <header class="flex shrink-0 items-center justify-between gap-gutter-md border-b border-light-outline-variant px-gutter-md py-gutter-md dark:border-dark-outline-variant sm:px-gutter-lg lg:px-gutter-xl">
                <div class="flex min-w-0 items-center gap-gutter-md">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">auto_awesome</span>
                    </span>
                    <div class="flex min-w-0 flex-col">
                        <h1 class="truncate font-title text-title-md text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Asisten AI') }}
                        </h1>
                        <p class="truncate font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            @if ($conversation?->title)
                                {{ $conversation->title }}
                            @else
                                {{ __('Ceritakan tugasmu, AI akan menyusun prioritasnya.') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-gutter-sm">
                    @if ($conversations->isNotEmpty())
                        <x-dropdown align="right" width="w-72">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-label text-label-md text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">history</span>
                                    <span>{{ __('Riwayat') }}</span>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="border-b border-light-outline-variant pb-gutter-xs dark:border-dark-outline-variant">
                                    <form method="POST" action="{{ route('ai.conversations.store') }}">
                                        @csrf

                                        <button type="submit" class="flex w-full items-center gap-gutter-sm rounded-full px-gutter-md py-2.5 text-start font-label text-label-lg text-light-secondary transition-colors duration-state-change hover:bg-light-secondary-container/50 dark:text-dark-secondary dark:hover:bg-dark-secondary-container/30">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                                            {{ __('Obrolan baru') }}
                                        </button>
                                    </form>
                                </div>

                                <div class="max-h-72 overflow-y-auto pt-gutter-xs">
                                    @foreach ($conversations as $item)
                                        <a href="{{ route('ai.conversations.show', $item) }}" class="block rounded-md px-gutter-md py-2 transition-colors duration-state-change {{ $item->is($conversation) ? 'bg-light-secondary-container/60 text-light-on-secondary-container dark:bg-dark-secondary-container/50 dark:text-dark-on-secondary-container' : 'text-light-on-surface hover:bg-light-surface-container-low dark:text-dark-on-surface dark:hover:bg-dark-surface-container-high' }}">
                                            <span class="block truncate font-label text-label-md">
                                                {{ $item->title ?: __('Obrolan baru') }}
                                            </span>
                                            <span class="mt-0.5 block font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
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

                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-label text-label-md text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface">
                                {{ __('Batalkan') }}
                            </button>
                        </form>
                    @endif
                </div>
            </header>

            @if (session('status'))
                <div class="mx-gutter-md mt-gutter-md flex shrink-0 items-center justify-between gap-gutter-md rounded-xl bg-light-success-container px-gutter-lg py-gutter-md font-body text-body-md text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container sm:mx-gutter-lg lg:mx-gutter-xl">
                    <span>{{ session('status') }}</span>
                    <a href="{{ route('tasks.index') }}" class="shrink-0 font-label text-label-lg underline">
                        {{ __('Lihat tugas') }}
                    </a>
                </div>
            @endif

            @if (session('error'))
                <div class="mx-gutter-md mt-gutter-md shrink-0 rounded-xl bg-light-warning-container px-gutter-lg py-gutter-md text-center font-body text-body-sm text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container sm:mx-gutter-lg lg:mx-gutter-xl">
                    {{ session('error') }}
                </div>
            @endif

            <div
                class="flex-1 overflow-y-auto"
                x-data
                x-init="$el.scrollTop = $el.scrollHeight"
            >
                @if ($messages->isNotEmpty())
                    <div class="mx-auto flex w-full max-w-3xl flex-col gap-gutter-lg px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
                        @foreach ($messages as $message)
                            @if ($message->role === 'user')
                                <div class="flex items-start justify-end gap-gutter-md">
                                    <div class="flex max-w-[88%] flex-col items-end gap-1.5 sm:max-w-[80%]">
                                        <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                            {{ auth()->user()->name }}
                                        </span>
                                        <div class="whitespace-pre-line rounded-xl rounded-tr-sm bg-light-primary px-gutter-lg py-gutter-md font-body text-body-md text-light-on-primary dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                            {{ $message->content }}
                                        </div>
                                    </div>

                                    <span class="mt-5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-primary-container font-label text-label-md text-light-on-primary-container dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                </div>
                            @else
                                <div class="flex items-start justify-start gap-gutter-md">
                                    <span class="mt-5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">auto_awesome</span>
                                    </span>

                                    <div class="flex min-w-0 max-w-[88%] flex-col items-start gap-1.5 sm:max-w-[80%]">
                                        <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                            {{ __('Asisten AI') }}
                                        </span>
                                        <div class="whitespace-pre-line rounded-xl rounded-tl-sm border border-light-outline-variant bg-light-surface-container p-gutter-md font-body text-body-md leading-relaxed text-light-on-surface dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface lg:p-gutter-lg">
                                            {{ $message->content }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="flex min-h-[55vh] items-center justify-center px-gutter-md py-gutter-xl lg:min-h-full">
                        <div class="flex w-full max-w-2xl flex-col items-center text-center">
                            <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">auto_awesome</span>
                            </span>

                            <h2 class="mt-gutter-md font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">
                                {{ __('Ada tugas apa hari ini?') }}
                            </h2>

                            <p class="mx-auto mt-gutter-sm max-w-md font-body text-body-md leading-relaxed text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ __('Ceritakan tugasmu, termasuk rincian atau tenggatnya. AI akan memecahnya menjadi subtugas dan menyusun prioritas.') }}
                            </p>

                            <div class="mt-gutter-xl w-full text-left">
                                <x-ai-prompt :rows="3" />
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            @if ($messages->isNotEmpty())
                <div class="shrink-0 border-t border-light-outline-variant px-gutter-md py-gutter-md dark:border-dark-outline-variant sm:px-gutter-lg lg:px-gutter-xl">
                    <div class="mx-auto max-w-3xl">
                        <x-ai-prompt :rows="2" />
                    </div>
                </div>
            @endif
        </section>

        <!-- Right: Flush Plan Panel -->
        @if ($draft)
            <aside aria-label="Panel rencana prioritas" class="flex w-full shrink-0 flex-col border-t border-light-outline-variant bg-light-surface-container dark:border-dark-outline-variant dark:bg-dark-surface-container-low lg:h-full lg:min-h-0 lg:w-96 lg:overflow-hidden lg:rounded-l-2xl lg:border-l lg:border-t-0 xl:w-[26rem]">
                <div class="flex shrink-0 items-start justify-between gap-gutter-sm border-b border-light-outline-variant p-gutter-lg dark:border-dark-outline-variant">
                    <div class="flex min-w-0 flex-col gap-gutter-xs">
                        <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                            {{ __('Rencana prioritas') }}
                        </h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ __('Diurutkan dari yang paling perlu dikerjakan.') }}
                        </p>
                    </div>

                    <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full bg-light-surface-container-high px-3 py-1 font-label text-label-sm text-light-on-surface dark:bg-dark-surface-container-high dark:text-dark-on-surface">
                        {{ count($draft['tasks']) }} {{ __('tugas') }}
                    </span>
                </div>

                <div class="flex min-h-0 flex-1 flex-col gap-gutter-md overflow-y-auto p-gutter-lg">
                    @foreach ($draft['tasks'] as $index => $task)
                        <article class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container-low/70 p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <div class="flex items-start gap-gutter-sm">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-light-primary-container font-label text-label-md text-light-on-primary-container dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                    {{ $index + 1 }}
                                </span>

                                <div class="flex min-w-0 flex-1 flex-col gap-1">
                                    <div class="flex items-center justify-between gap-gutter-xs">
                                        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">
                                            {{ $task['title'] }}
                                        </h3>
                                        <x-quadrant-badge :quadrant="$task['quadrant']" class="shrink-0" />
                                    </div>

                                    <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        {{ $task['deadline'] ? \Illuminate\Support\Carbon::parse($task['deadline'])->format('d M Y, H:i') : __('Tanpa tenggat') }}
                                    </span>
                                </div>
                            </div>

                            @if ($task['description'])
                                <p class="whitespace-pre-line font-body text-body-sm leading-relaxed text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ $task['description'] }}
                                </p>
                            @endif

                            @if ($task['reason'])
                                <p class="font-body text-body-sm leading-relaxed text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    <strong class="text-light-on-surface dark:text-dark-on-surface">{{ __('Alasan prioritas:') }}</strong>
                                    {{ $task['reason'] }}
                                </p>
                            @endif

                            @if (count($task['subtasks']) > 0)
                                <div class="flex flex-col gap-gutter-xs border-t border-light-outline-variant/60 pt-gutter-xs dark:border-dark-outline-variant/60">
                                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        {{ __('Subtugas') }}
                                    </span>

                                    @foreach ($task['subtasks'] as $subtask)
                                        <div class="flex items-center justify-between gap-gutter-sm">
                                            <span class="font-body text-body-sm text-light-on-surface dark:text-dark-on-surface">
                                                • {{ $subtask['title'] }}
                                            </span>
                                            <x-quadrant-badge :quadrant="$subtask['quadrant']" class="shrink-0" />
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="flex shrink-0 flex-col gap-gutter-sm border-t border-light-outline-variant p-gutter-lg dark:border-dark-outline-variant">
                    <form
                        method="POST"
                        action="{{ route('ai.tasks.store') }}"
                        x-data="{ saving: false }"
                        @submit="saving = true"
                    >
                        @csrf

                        <x-primary-button type="submit" x-bind:disabled="saving" class="w-full">
                            <span x-show="!saving">{{ __('Tambahkan ke list tugas') }}</span>
                            <span x-show="saving" x-cloak>{{ __('Menambahkan...') }}</span>
                        </x-primary-button>
                    </form>

                    <p class="text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        {{ __('Tugas baru akan dibuat dengan status Belum. Kamu bisa edit setelah ditambahkan.') }}
                    </p>
                </div>
            </aside>
        @endif
    </div>
</x-app-layout>
