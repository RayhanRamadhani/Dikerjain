@php
    $aiMessages = $aiMessages ?? collect();
    $aiPlan = $aiPlan ?? null;
    $planTasks = is_array($aiPlan['tasks'] ?? null) ? $aiPlan['tasks'] : [];

    $toFormPayload = static function (array $task): array {
        $deadlineAt = is_string($task['deadline'] ?? null) && $task['deadline'] !== ''
            ? \Illuminate\Support\Carbon::parse($task['deadline'])
            : null;

        return [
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
    };

    $firstPlanPayload = $planTasks === [] ? null : $toFormPayload($planTasks[0]);
    $autoFill = $firstPlanPayload !== null && ! session()->hasOldInput();
@endphp

<div class="flex h-full flex-col overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container dark:border-dark-outline-variant dark:bg-dark-surface-container">
    <header class="flex shrink-0 items-start justify-between gap-gutter-sm border-b border-light-outline-variant p-gutter-lg dark:border-dark-outline-variant">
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

    <div
        class="flex min-h-0 flex-1 flex-col gap-gutter-sm overflow-y-auto p-gutter-lg"
        x-data
        x-init="$el.scrollTop = $el.scrollHeight"
    >
        @if ($aiMessages->isNotEmpty())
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
        @else
            <div class="flex flex-1 flex-col items-center justify-center gap-gutter-sm py-gutter-xl text-center">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">forum</span>
                </span>
                <p class="max-w-xs font-body text-body-sm leading-relaxed text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Belum ada percakapan. Ceritakan tugasmu di bawah, nanti form otomatis terisi.') }}
                </p>
            </div>
        @endif
    </div>

    <div class="shrink-0 border-t border-light-outline-variant p-gutter-lg dark:border-dark-outline-variant">
        <x-ai-prompt
            :rows="3"
            context="task-create"
            name="ai_description"
            input-id="ai-description"
            :hint="false"
        />

        <p class="mt-gutter-sm text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
            {{ __('Hasil AI belum tersimpan. Rencana prioritas teratas otomatis mengisi form.') }}
        </p>
    </div>

    @if ($autoFill)
        <div
            x-data
            x-init="$nextTick(() => $dispatch('fill-task-form', { ...{{ \Illuminate\Support\Js::from($firstPlanPayload) }}, __auto: true }))"
            class="hidden"
            data-ai-autofill
        ></div>
    @endif
</div>
