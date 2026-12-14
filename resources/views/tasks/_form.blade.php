@php
    $task = $task ?? null;

    $isImportant = filter_var(old('is_important', $task?->is_important ?? false), FILTER_VALIDATE_BOOLEAN);
    $isUrgent = filter_var(old('is_urgent', $task?->is_urgent ?? false), FILTER_VALIDATE_BOOLEAN);
    $startDateValue = old('start_date', $task?->start_date?->format('Y-m-d\TH:i'));
    $deadlineValue = old('deadline', $task?->deadline?->format('Y-m-d\TH:i'));
    $hasDeadline = session()->hasOldInput()
        ? filter_var(old('has_deadline', false), FILTER_VALIDATE_BOOLEAN)
        : $task?->deadline !== null;

    $defaultSubtasks = [];

    if ($task !== null) {
        $defaultSubtasks = $task->subtasks
            ->map(fn ($subtask) => [
                'id' => $subtask->id,
                'title' => $subtask->title,
                'is_important' => $subtask->is_important,
                'is_urgent' => $subtask->is_urgent,
            ])
            ->all();
    }

    $oldSubtasks = old('subtasks');
    $rawSubtasks = is_array($oldSubtasks) ? $oldSubtasks : $defaultSubtasks;

    $subtaskRows = collect($rawSubtasks)
        ->values()
        ->map(function ($subtask, int $index): array {
            $subtask = is_array($subtask) ? $subtask : [];

            return [
                'uid' => 'subtask-'.$index,
                'id' => $subtask['id'] ?? null,
                'title' => $subtask['title'] ?? '',
                'is_important' => filter_var($subtask['is_important'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'is_urgent' => filter_var($subtask['is_urgent'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        })
        ->all();
@endphp

<form
    method="POST"
    action="{{ $formAction }}"
    class="space-y-6"
    @fill-task-form.window="fillFromAi($event.detail)"
    x-data="{
        subtasks: @js($subtaskRows),
        isImportant: {{ $isImportant ? 'true' : 'false' }},
        isUrgent: {{ $isUrgent ? 'true' : 'false' }},
        hasDeadline: {{ $hasDeadline ? 'true' : 'false' }},
        quadrantOptions: [
            {
                code: 'Q1',
                title: 'Penting + Mendesak',
                description: 'Kerjakan sekarang',
                important: true,
                urgent: true,
                badgeClasses: 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                selectedClasses: 'border-amber-400 bg-amber-50 ring-2 ring-amber-500/20 dark:border-amber-500/50 dark:bg-amber-500/10',
                iconClasses: 'text-amber-600 dark:text-amber-400',
            },
            {
                code: 'Q2',
                title: 'Penting + Tidak mendesak',
                description: 'Jadwalkan',
                important: true,
                urgent: false,
                badgeClasses: 'bg-violet-100 text-violet-700 dark:bg-violet-500/20 dark:text-violet-300',
                selectedClasses: 'border-violet-400 bg-violet-50 ring-2 ring-violet-500/20 dark:border-violet-500/50 dark:bg-violet-500/10',
                iconClasses: 'text-violet-600 dark:text-violet-400',
            },
            {
                code: 'Q3',
                title: 'Tidak penting + Mendesak',
                description: 'Delegasikan',
                important: false,
                urgent: true,
                badgeClasses: 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300',
                selectedClasses: 'border-sky-400 bg-sky-50 ring-2 ring-sky-500/20 dark:border-sky-500/50 dark:bg-sky-500/10',
                iconClasses: 'text-sky-600 dark:text-sky-400',
            },
            {
                code: 'Q4',
                title: 'Tidak penting + Tidak mendesak',
                description: 'Buang / nanti',
                important: false,
                urgent: false,
                badgeClasses: 'bg-slate-100 text-slate-600 dark:bg-slate-700/50 dark:text-slate-300',
                selectedClasses: 'border-slate-400 bg-slate-100 ring-2 ring-slate-500/20 dark:border-slate-500 dark:bg-slate-700/50',
                iconClasses: 'text-slate-600 dark:text-slate-300',
            },
        ],
        addSubtask() {
            this.subtasks.push({
                uid: 'new-' + Date.now() + '-' + Math.random().toString(36).slice(2),
                id: null,
                title: '',
                is_important: false,
                is_urgent: false,
            });
        },
        removeSubtask(index) {
            this.subtasks.splice(index, 1);
        },
        isTaskQuadrant(option) {
            return this.isImportant === option.important && this.isUrgent === option.urgent;
        },
        setTaskQuadrant(option) {
            this.isImportant = option.important;
            this.isUrgent = option.urgent;
        },
        isSubtaskQuadrant(subtask, option) {
            return subtask.is_important === option.important && subtask.is_urgent === option.urgent;
        },
        setSubtaskQuadrant(subtask, option) {
            subtask.is_important = option.important;
            subtask.is_urgent = option.urgent;
        },
        fillFromAi(task) {
            this.$refs.title.value = task.title ?? '';
            this.$refs.description.value = task.description ?? '';
            this.$refs.startDate.value = '';
            this.hasDeadline = Boolean(task.deadline);
            this.isImportant = Boolean(task.is_important);
            this.isUrgent = Boolean(task.is_urgent);
            this.subtasks = (task.subtasks ?? []).map((subtask, index) => ({
                uid: 'ai-' + Date.now() + '-' + index,
                id: null,
                title: subtask.title ?? '',
                is_important: Boolean(subtask.is_important),
                is_urgent: Boolean(subtask.is_urgent),
            }));

            this.$nextTick(() => {
                this.$refs.deadline.value = task.deadline ?? '';
                this.$refs.title?.focus();
                this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        },
    }"
>
    @csrf

    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg dark:border-white/10 dark:bg-gray-900">
        <div class="space-y-6 p-6">
            <div>
                <x-input-label for="title" :value="__('Judul Tugas')" />
                <x-text-input
                    id="title"
                    x-ref="title"
                    name="title"
                    type="text"
                    class="mt-1 block w-full"
                    :value="old('title', $task?->title)"
                    placeholder="Contoh: Selesaikan laporan praktikum"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" :value="__('Deskripsi (opsional)')" />
                <textarea
                    id="description"
                    x-ref="description"
                    name="description"
                    rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder:text-gray-500"
                    placeholder="Catatan singkat tentang tugas ini..."
                >{{ old('description', $task?->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4 dark:border-white/10 dark:bg-gray-800/30">
                <div>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Rentang tanggal') }}
                    </p>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        Tentukan kapan tugas ini dimulai dan kapan tenggatnya.
                    </p>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="start_date" :value="__('Dari tanggal (opsional)')" />
                        <x-text-input
                            id="start_date"
                            x-ref="startDate"
                            name="start_date"
                            type="datetime-local"
                            class="mt-1 block w-full"
                            :value="$startDateValue"
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Kapan tugas ini mulai.
                        </p>
                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label for="has_deadline" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                <input
                                    id="has_deadline"
                                    name="has_deadline"
                                    type="checkbox"
                                    value="1"
                                    x-model="hasDeadline"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:focus:ring-indigo-500"
                                >
                                {{ __('Sampai tanggal') }}
                            </label>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                Centang kalau ada tenggat.
                            </span>
                        </div>
                        <x-text-input
                            id="deadline"
                            x-ref="deadline"
                            name="deadline"
                            type="datetime-local"
                            class="mt-2 block w-full disabled:cursor-not-allowed disabled:opacity-50"
                            :value="$deadlineValue"
                            x-bind:disabled="!hasDeadline"
                            x-bind:required="hasDeadline"
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Batas akhir pengerjaan tugas.
                        </p>
                        <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <x-input-label :value="__('Seberapa penting tugasnya?')" />
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Pilih salah satu.') }}
                    </span>
                </div>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <template x-for="option in quadrantOptions" :key="option.code">
                        <button
                            type="button"
                            @click="setTaskQuadrant(option)"
                            :class="isTaskQuadrant(option)
                                ? option.selectedClasses
                                : 'border-gray-200 bg-white hover:bg-gray-50 dark:border-white/10 dark:bg-gray-900 dark:hover:bg-gray-800'"
                            :aria-pressed="isTaskQuadrant(option)"
                            class="w-full rounded-lg border p-4 text-left transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-900"
                        >
                            <span class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold" :class="option.badgeClasses" x-text="option.code"></span>
                                <svg
                                    x-show="isTaskQuadrant(option)"
                                    x-cloak
                                    class="h-4 w-4"
                                    :class="option.iconClasses"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="2"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            <span class="mt-2 block text-sm font-medium text-gray-900 dark:text-gray-100" x-text="option.title"></span>
                            <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400" x-text="option.description"></span>
                        </button>
                    </template>
                </div>

                <input type="hidden" name="is_important" value="{{ $isImportant ? '1' : '0' }}" x-bind:value="isImportant ? '1' : '0'">
                <input type="hidden" name="is_urgent" value="{{ $isUrgent ? '1' : '0' }}" x-bind:value="isUrgent ? '1' : '0'">
            </div>
        </div>
    </div>

    <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg dark:border-white/10 dark:bg-gray-900">
        <div class="p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Subtugas') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Pecah tugas jadi langkah kecil. Tiap subtugas punya tingkat kepentingannya sendiri.
                    </p>
                </div>

                <button
                    type="button"
                    @click.prevent="addSubtask()"
                    class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-900"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ __('Tambah Subtugas') }}
                </button>
            </div>

            <x-input-error :messages="$errors->get('subtasks')" class="mt-3" />
            <x-input-error :messages="$errors->get('subtasks.*.title')" class="mt-2" />

            <div x-show="subtasks.length === 0" class="mt-4 rounded-lg border border-dashed border-gray-300 p-6 text-center dark:border-gray-700">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Belum ada subtugas. Klik tombol di atas kalau tugas ini perlu dipecah.
                </p>
            </div>

            <div class="mt-4 space-y-4">
                <template x-for="(subtask, index) in subtasks" :key="subtask.uid">
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-800/50">
                        <div class="flex items-start gap-3">
                            <div class="min-w-0 flex-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Judul Subtugas
                                </label>
                                <input
                                    type="text"
                                    x-model="subtask.title"
                                    x-bind:name="`subtasks[${index}][title]`"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder:text-gray-500"
                                    placeholder="Contoh: Kumpulkan data"
                                    required
                                >
                            </div>

                            <button
                                type="button"
                                @click="removeSubtask(index)"
                                class="mt-6 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md text-gray-400 transition hover:bg-rose-50 hover:text-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500 dark:hover:bg-rose-500/10 dark:hover:text-rose-400"
                                aria-label="Hapus subtugas"
                            >
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>

                        <input type="hidden" x-bind:name="`subtasks[${index}][id]`" :value="subtask.id ?? ''">
                        <input type="hidden" x-bind:name="`subtasks[${index}][is_important]`" :value="subtask.is_important ? '1' : '0'">
                        <input type="hidden" x-bind:name="`subtasks[${index}][is_urgent]`" :value="subtask.is_urgent ? '1' : '0'">

                        <div class="mt-3">
                            <p class="text-xs font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Seberapa penting subtugasnya?') }}
                            </p>

                            <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <template x-for="option in quadrantOptions" :key="'subtask-' + index + '-' + option.code">
                                    <button
                                        type="button"
                                        @click="setSubtaskQuadrant(subtask, option)"
                                        :class="isSubtaskQuadrant(subtask, option)
                                            ? option.selectedClasses
                                            : 'border-gray-200 bg-white hover:bg-gray-50 dark:border-white/10 dark:bg-gray-900 dark:hover:bg-gray-800'"
                                        :aria-pressed="isSubtaskQuadrant(subtask, option)"
                                        class="w-full rounded-lg border p-2.5 text-left transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50 dark:focus:ring-offset-gray-800"
                                    >
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold" :class="option.badgeClasses" x-text="option.code"></span>
                                            <svg
                                                x-show="isSubtaskQuadrant(subtask, option)"
                                                x-cloak
                                                class="h-4 w-4"
                                                :class="option.iconClasses"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke-width="2"
                                                stroke="currentColor"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                        </span>
                                        <span class="mt-1 block text-xs font-medium text-gray-800 dark:text-gray-200" x-text="option.title"></span>
                                        <span class="mt-0.5 block text-[11px] text-gray-500 dark:text-gray-400" x-text="option.description"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <a
            href="{{ route('tasks.index') }}"
            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-900"
        >
            {{ __('Batal') }}
        </a>

        <x-primary-button>
            {{ $submitLabel }}
        </x-primary-button>
    </div>
</form>
