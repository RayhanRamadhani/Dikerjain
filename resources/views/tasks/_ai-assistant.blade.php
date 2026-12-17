@php
    $aiMessages = $aiMessages ?? collect();
    $aiPlan = $aiPlan ?? null;
    $planTasks = is_array($aiPlan['tasks'] ?? null) ? $aiPlan['tasks'] : [];
@endphp

<div class="flex flex-col gap-gutter-lg overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
    <header class="flex items-start justify-between gap-gutter-sm">
        <div class="flex min-w-0 items-center gap-gutter-sm">
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">auto_awesome</span>
            </span>
            <div class="flex min-w-0 flex-col">
                <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">{{ __('Asisten AI') }}</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Ceritakan tugas, lalu isi form dari hasilnya.') }}
                </p>
            </div>
        </div>

        <a href="{{ route('ai.index') }}" class="shrink-0 font-label text-label-md text-light-secondary hover:underline dark:text-dark-secondary">
            {{ __('Riwayat') }}
        </a>
    </header>

    <x-ai-prompt
        :rows="3"
        context="task-create"
        name="ai_description"
        input-id="ai-description"
        hint="Hasil AI belum tersimpan. Klik Isi form untuk memakai salah satu rencana."
    />

    @if ($aiMessages->isNotEmpty())
        <div class="flex flex-col gap-gutter-sm">
            @foreach ($aiMessages as $message)
                @if ($message->role === 'user')
                    <div class="flex justify-end">
                        <p class="max-w-[90%] whitespace-pre-line rounded-2xl rounded-tr-sm bg-light-secondary px-gutter-md py-2 font-body text-body-sm leading-relaxed text-light-on-secondary dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">
                            {{ $message->content }}
                        </p>
                    </div>
                @else
                    <div class="flex justify-start">
                        <p class="max-w-[90%] whitespace-pre-line rounded-2xl rounded-tl-sm border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-body text-body-sm leading-relaxed text-light-on-surface-variant dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface-variant">
                            {{ $message->content }}
                        </p>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    @if ($planTasks !== [])
        <div class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                        {{ __('Rencana prioritas') }}
                    </p>
                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        {{ __('Pilih satu untuk mengisi form.') }}
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center rounded-full bg-light-surface-container-high px-2.5 py-0.5 font-label text-label-sm text-light-on-surface dark:bg-dark-surface-container-high dark:text-dark-on-surface">
                    {{ count($planTasks) }} {{ __('tugas') }}
                </span>
            </div>

            <div class="flex flex-col gap-gutter-sm">
                @foreach ($planTasks as $task)
                    @php
                        $deadlineAt = is_string($task['deadline'] ?? null) && $task['deadline'] !== ''
                            ? \Illuminate\Support\Carbon::parse($task['deadline'])
                            : null;

                        $taskPayload = [
                            'title' => $task['title'] ?? '',
                            'description' => $task['description'] ?? '',
                            'deadline' => $deadlineAt?->format('Y-m-d\TH:i'),
                            'is_important' => (bool) ($task['is_important'] ?? false),
                            'is_urgent' => (bool) ($task['is_urgent'] ?? false),
                            'subtasks' => collect($task['subtasks'] ?? [])
                                ->filter(fn ($subtask): bool => is_array($subtask) && is_string($subtask['title'] ?? null))
                                ->map(fn (array $subtask): array => [
                                    'title' => $subtask['title'],
                                    'is_important' => (bool) ($subtask['is_important'] ?? false),
                                    'is_urgent' => (bool) ($subtask['is_urgent'] ?? false),
                                ])
                                ->values()
                                ->all(),
                        ];
                    @endphp

                    <article class="flex flex-col gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container-low p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <div class="min-w-0">
                                <p class="font-label text-label-sm uppercase text-light-secondary dark:text-dark-secondary">
                                    {{ __('Prioritas') }} {{ $loop->iteration }}
                                </p>
                                <h3 class="mt-1 font-title text-title-md text-light-on-surface dark:text-dark-on-surface">
                                    {{ $task['title'] ?? __('Tanpa judul') }}
                                </h3>
                            </div>

                            <x-quadrant-badge :quadrant="$task['quadrant'] ?? 'Q4'" />
                        </div>

                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            @if ($deadlineAt)
                                Tenggat {{ $deadlineAt->format('d M Y, H:i') }}
                            @else
                                Tanpa tenggat
                            @endif
                            · {{ count($taskPayload['subtasks']) }} {{ __('subtugas') }}
                        </p>

                        @if (is_string($task['reason'] ?? null) && $task['reason'] !== '')
                            <p class="line-clamp-2 font-body text-body-sm leading-relaxed text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ $task['reason'] }}
                            </p>
                        @endif

                        <button
                            type="button"
                            @click="$dispatch('fill-task-form', {{ \Illuminate\Support\Js::from($taskPayload) }})"
                            class="inline-flex w-full items-center justify-center rounded-full bg-light-secondary px-gutter-md py-2.5 font-label text-label-lg text-light-on-secondary transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-light-secondary focus:ring-offset-2 focus:ring-offset-light-surface-container-low dark:bg-dark-secondary-container dark:text-dark-on-secondary-container dark:focus:ring-dark-secondary dark:focus:ring-offset-dark-surface-container-low"
                        >
                            {{ __('Isi form') }}
                        </button>
                    </article>
                @endforeach
            </div>

            <p class="text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ __('Punya beberapa tugas? Isi form satu per satu, lalu simpan.') }}
            </p>
        </div>
    @endif
</div>
