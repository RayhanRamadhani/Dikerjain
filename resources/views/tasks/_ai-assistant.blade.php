@php
    $aiMessages = $aiMessages ?? collect();
    $aiPlan = $aiPlan ?? null;
    $planTasks = is_array($aiPlan['tasks'] ?? null) ? $aiPlan['tasks'] : [];
@endphp

<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
    <div class="flex items-start justify-between gap-3 border-b border-gray-200 p-4 dark:border-white/10">
        <div class="flex min-w-0 items-center gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-violet-600 text-white dark:bg-violet-500">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                </svg>
            </span>

            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                    {{ __('Asisten AI') }}
                </p>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    {{ __('Ceritakan tugas, lalu isi form dari hasilnya.') }}
                </p>
            </div>
        </div>

        <a href="{{ route('ai.index') }}" class="shrink-0 text-xs font-medium text-violet-600 hover:text-violet-500 dark:text-violet-300 dark:hover:text-violet-200">
            {{ __('Riwayat') }}
        </a>
    </div>

    <div class="p-4">
        <x-ai-prompt
            :rows="3"
            context="task-create"
            name="ai_description"
            input-id="ai-description"
            hint="Hasil AI belum tersimpan. Klik Isi form untuk memakai salah satu rencana."
        />
    </div>

    @if ($aiMessages->isNotEmpty() || $planTasks !== [])
        <div class="border-t border-gray-200 p-4 dark:border-white/10">
            @if ($aiMessages->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($aiMessages as $message)
                        @if ($message->role === 'user')
                            <div class="flex justify-end">
                                <p class="max-w-[90%] whitespace-pre-line rounded-2xl rounded-tr-sm bg-indigo-600 px-3 py-2 text-xs leading-relaxed text-white">
                                    {{ $message->content }}
                                </p>
                            </div>
                        @else
                            <div class="flex justify-start">
                                <p class="max-w-[90%] whitespace-pre-line rounded-2xl rounded-tl-sm border border-gray-200 bg-gray-50 px-3 py-2 text-xs leading-relaxed text-gray-700 dark:border-white/10 dark:bg-gray-800/70 dark:text-gray-300">
                                    {{ $message->content }}
                                </p>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($planTasks !== [])
                <div class="{{ $aiMessages->isNotEmpty() ? 'mt-4 border-t border-gray-200 pt-4 dark:border-white/10' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                {{ __('Rencana prioritas') }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Pilih satu untuk mengisi form.') }}
                            </p>
                        </div>

                        <span class="inline-flex shrink-0 items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[11px] font-semibold text-gray-600 dark:border-white/10 dark:bg-gray-800/70 dark:text-gray-300">
                            {{ count($planTasks) }} {{ __('tugas') }}
                        </span>
                    </div>

                    <div class="mt-3 space-y-2">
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

                            <article class="rounded-xl border border-gray-200 bg-gray-50/60 p-3 dark:border-white/10 dark:bg-gray-800/40">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-500">
                                            {{ __('Prioritas') }} {{ $loop->iteration }}
                                        </p>
                                        <h3 class="mt-1 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $task['title'] ?? __('Tanpa judul') }}
                                        </h3>
                                    </div>

                                    <x-quadrant-badge :quadrant="$task['quadrant'] ?? 'Q4'" />
                                </div>

                                <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px] text-gray-500 dark:text-gray-400">
                                    <span>
                                        {{ $deadlineAt?->format('d M Y, H:i') ?? __('Tanpa tenggat') }}
                                    </span>
                                    <span class="h-1 w-1 rounded-full bg-gray-400 dark:bg-gray-600"></span>
                                    <span>{{ count($taskPayload['subtasks']) }} {{ __('subtugas') }}</span>
                                </div>

                                @if (is_string($task['reason'] ?? null) && $task['reason'] !== '')
                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                                        {{ $task['reason'] }}
                                    </p>
                                @endif

                                <button
                                    type="button"
                                    @click="$dispatch('fill-task-form', {{ \Illuminate\Support\Js::from($taskPayload) }})"
                                    class="mt-3 inline-flex w-full items-center justify-center rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 focus:ring-offset-gray-50 dark:bg-violet-500 dark:focus:ring-offset-gray-900 dark:hover:bg-violet-400"
                                >
                                    {{ __('Isi form') }}
                                </button>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($planTasks !== [])
                <p class="mt-3 text-center text-[11px] text-gray-500 dark:text-gray-400">
                    {{ __('Punya beberapa tugas? Isi form satu per satu, lalu simpan.') }}
                </p>
            @endif
        </div>
    @endif
</div>
