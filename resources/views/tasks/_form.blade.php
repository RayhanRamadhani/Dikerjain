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
    class="flex flex-col gap-gutter-lg"
    @fill-task-form.window="fillFromAi($event.detail, $event.detail.__auto ?? false)"
    x-data="{
        subtasks: @js($subtaskRows),
        aiFilled: false,
        aiFilledFields: {
            identity: false,
            deadline: false,
            quadrant: false,
        },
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
                badgeClasses: 'bg-light-warning-container text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container',
                selectedClasses: 'border-light-warning bg-light-warning-container/30 dark:border-dark-warning dark:bg-dark-warning-container/20',
                iconClasses: 'text-light-warning dark:text-dark-warning',
            },
            {
                code: 'Q2',
                title: 'Penting + Tidak mendesak',
                description: 'Jadwalkan',
                important: true,
                urgent: false,
                badgeClasses: 'bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container',
                selectedClasses: 'border-light-secondary bg-light-secondary-container/30 dark:border-dark-secondary dark:bg-dark-secondary-container/20',
                iconClasses: 'text-light-secondary dark:text-dark-secondary',
            },
            {
                code: 'Q3',
                title: 'Tidak penting + Mendesak',
                description: 'Delegasikan',
                important: false,
                urgent: true,
                badgeClasses: 'bg-light-info-container text-light-on-info-container dark:bg-dark-info-container dark:text-dark-on-info-container',
                selectedClasses: 'border-light-info bg-light-info-container/30 dark:border-dark-info dark:bg-dark-info-container/20',
                iconClasses: 'text-light-info dark:text-dark-info',
            },
            {
                code: 'Q4',
                title: 'Tidak penting + Tidak mendesak',
                description: 'Buang / nanti',
                important: false,
                urgent: false,
                badgeClasses: 'bg-light-surface-container-high text-light-on-surface-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant',
                selectedClasses: 'border-light-outline bg-light-surface-container-high dark:border-dark-outline dark:bg-dark-surface-container-high',
                iconClasses: 'text-light-on-surface-variant dark:text-dark-on-surface-variant',
            },
        ],
        addSubtask() {
            this.subtasks.push({
                uid: 'new-' + Date.now() + '-' + Math.random().toString(36).slice(2),
                id: null,
                title: '',
                is_important: false,
                is_urgent: false,
                fromAi: false,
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
        fillFromAi(task, auto = false) {
            this.aiFilled = true;
            this.aiFilledFields = {
                identity: true,
                deadline: Boolean(task.deadline),
                quadrant: true,
            };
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
                fromAi: true,
            }));

            this.$nextTick(() => {
                this.$refs.deadline.value = task.deadline ?? '';

                if (!auto) {
                    this.$refs.title?.focus();
                    this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        },
    }"
>
    @csrf

    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <input type="hidden" name="from_ai_plan" :value="aiFilled ? '1' : '0'">

    <div
        x-show="aiFilled"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-cloak
        class="flex items-start gap-gutter-sm rounded-xl border border-light-success/40 bg-light-success-container px-gutter-md py-3 dark:border-dark-success/40 dark:bg-dark-success-container"
        role="status"
    >
        <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
        <div class="flex flex-col gap-0.5">
            <p class="font-label text-label-md text-light-on-success-container dark:text-dark-on-success-container">
                Rencana Bima sudah diisi ke form
            </p>
            <p class="font-body text-body-sm text-light-on-success-container/80 dark:text-dark-on-success-container/80">
                Periksa kembali detailnya sebelum disimpan.
            </p>
        </div>
    </div>

    <!-- Identitas -->
    <section
        class="flex flex-col gap-gutter-md rounded-xl border bg-light-surface-container p-gutter-lg transition-colors dark:bg-dark-surface-container"
        :class="aiFilledFields.identity
            ? 'border-light-success ring-1 ring-light-success/30 dark:border-dark-success dark:ring-dark-success/30'
            : 'border-light-outline-variant dark:border-dark-outline-variant'"
    >
        <div class="flex flex-col gap-gutter-xs">
            <label for="title" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Judul Tugas</label>
            <input
                id="title"
                x-ref="title"
                name="title"
                type="text"
                value="{{ old('title', $task?->title) }}"
                placeholder="Contoh: Selesaikan laporan praktikum"
                required
                autofocus
                class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant dark:focus:border-dark-primary dark:focus:ring-dark-primary"
            >
            <x-input-error :messages="$errors->get('title')" />
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Deskripsi (opsional)</label>
            <textarea
                id="description"
                x-ref="description"
                name="description"
                rows="3"
                placeholder="Catatan singkat tentang tugas ini..."
                class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant dark:focus:border-dark-primary dark:focus:ring-dark-primary"
            >{{ old('description', $task?->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" />
        </div>
    </section>

    <!-- Rentang Tanggal -->
    <section
        class="flex flex-col gap-gutter-md rounded-xl border bg-light-surface-container p-gutter-lg transition-colors dark:bg-dark-surface-container"
        :class="aiFilledFields.deadline
            ? 'border-light-success ring-1 ring-light-success/30 dark:border-dark-success dark:ring-dark-success/30'
            : 'border-light-outline-variant dark:border-dark-outline-variant'"
    >
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Rentang tanggal</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                Tentukan kapan tugas ini dimulai dan kapan tenggatnya.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
            <div class="flex flex-col gap-gutter-xs">
                <label for="start_date" class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Dari tanggal (opsional)</label>
                <input
                    id="start_date"
                    x-ref="startDate"
                    name="start_date"
                    type="datetime-local"
                    value="{{ $startDateValue }}"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kapan tugas ini mulai.</span>
                <x-input-error :messages="$errors->get('start_date')" />
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="has_deadline" class="inline-flex cursor-pointer items-center gap-2 font-label text-label-md text-light-on-surface dark:text-dark-on-surface">
                    <input
                        id="has_deadline"
                        name="has_deadline"
                        type="checkbox"
                        value="1"
                        x-model="hasDeadline"
                        class="rounded-sm border-light-outline bg-light-surface-container-low text-light-primary focus:ring-light-primary dark:border-dark-outline dark:bg-dark-surface-container-low dark:text-dark-primary dark:focus:ring-dark-primary"
                    >
                    <span>Sampai tanggal</span>
                </label>
                <input
                    id="deadline"
                    x-ref="deadline"
                    name="deadline"
                    type="datetime-local"
                    value="{{ $deadlineValue }}"
                    x-bind:disabled="!hasDeadline"
                    x-bind:required="hasDeadline"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Centang kalau ada tenggat.</span>
                <x-input-error :messages="$errors->get('deadline')" />
            </div>
        </div>
    </section>

    <!-- Prioritas -->
    <section
        class="flex flex-col gap-gutter-md rounded-xl border bg-light-surface-container p-gutter-lg transition-colors dark:bg-dark-surface-container"
        :class="aiFilledFields.quadrant
            ? 'border-light-success ring-1 ring-light-success/30 dark:border-dark-success dark:ring-dark-success/30'
            : 'border-light-outline-variant dark:border-dark-outline-variant'"
    >
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Seberapa penting tugasnya?</h2>
            <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pilih salah satu.</span>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
            <template x-for="option in quadrantOptions" :key="option.code">
                <button
                    type="button"
                    @click="setTaskQuadrant(option)"
                    :class="isTaskQuadrant(option)
                        ? option.selectedClasses
                        : 'border-light-outline-variant bg-light-surface-container-low hover:border-light-outline dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:hover:border-dark-outline'"
                    :aria-pressed="isTaskQuadrant(option)"
                    class="flex w-full flex-col gap-1.5 rounded-lg border p-gutter-md text-left transition-colors duration-state-change focus:outline-none focus:ring-2 focus:ring-light-primary focus:ring-offset-2 focus:ring-offset-light-surface-container dark:focus:ring-dark-primary dark:focus:ring-offset-dark-surface-container"
                >
                    <span class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm" :class="option.badgeClasses" x-text="option.code"></span>
                        <span class="material-symbols-outlined text-title-md" :class="option.iconClasses" x-show="isTaskQuadrant(option)" x-cloak aria-hidden="true">check_circle</span>
                    </span>
                    <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface" x-text="option.title"></span>
                    <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant" x-text="option.description"></span>
                </button>
            </template>
        </div>

        <input type="hidden" name="is_important" value="{{ $isImportant ? '1' : '0' }}" x-bind:value="isImportant ? '1' : '0'">
        <input type="hidden" name="is_urgent" value="{{ $isUrgent ? '1' : '0' }}" x-bind:value="isUrgent ? '1' : '0'">
    </section>

    <!-- Subtugas -->
    <section class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container">
        <header class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Subtugas</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Pecah tugas jadi langkah kecil. Tiap subtugas punya tingkat kepentingannya sendiri.
                </p>
            </div>

            <button
                type="button"
                @click.prevent="addSubtask()"
                class="inline-flex items-center gap-1.5 self-start rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-label text-label-md text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest sm:self-auto"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                Tambah Subtugas
            </button>
        </header>

        <x-input-error :messages="$errors->get('subtasks')" />
        <x-input-error :messages="$errors->get('subtasks.*.title')" />

        <div x-show="subtasks.length === 0" class="rounded-lg border border-dashed border-light-outline-variant p-gutter-lg text-center dark:border-dark-outline-variant">
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                Belum ada subtugas. Klik tombol di atas kalau tugas ini perlu dipecah.
            </p>
        </div>

        <div class="flex flex-col gap-gutter-md">
            <template x-for="(subtask, index) in subtasks" :key="subtask.uid">
                <div
                    class="flex flex-col gap-gutter-md rounded-lg border bg-light-surface-container-low p-gutter-md transition-colors dark:bg-dark-surface-container-low"
                    :class="subtask.fromAi
                        ? 'border-light-success ring-1 ring-light-success/30 dark:border-dark-success dark:ring-dark-success/30'
                        : 'border-light-outline-variant dark:border-dark-outline-variant'"
                >
                    <div class="flex items-start gap-gutter-sm">
                        <div class="min-w-0 flex-1">
                            <label class="block font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Judul Subtugas</label>
                            <input
                                type="text"
                                x-model="subtask.title"
                                x-bind:name="`subtasks[${index}][title]`"
                                placeholder="Contoh: Kumpulkan data"
                                required
                                class="mt-1.5 block w-full rounded border border-light-outline-variant bg-light-surface-container px-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                            >
                        </div>

                        <button
                            type="button"
                            @click="removeSubtask(index)"
                            class="mt-6 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-light-on-surface-variant transition-colors hover:bg-light-error-container hover:text-light-error focus:outline-none focus:ring-2 focus:ring-light-error dark:text-dark-on-surface-variant dark:hover:bg-dark-error-container/30 dark:hover:text-dark-error"
                            aria-label="Hapus subtugas"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        </button>
                    </div>

                    <input type="hidden" x-bind:name="`subtasks[${index}][id]`" :value="subtask.id ?? ''">
                    <input type="hidden" x-bind:name="`subtasks[${index}][is_important]`" :value="subtask.is_important ? '1' : '0'">
                    <input type="hidden" x-bind:name="`subtasks[${index}][is_urgent]`" :value="subtask.is_urgent ? '1' : '0'">

                    <div class="flex flex-col gap-2">
                        <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Seberapa penting subtugasnya?</p>

                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <template x-for="option in quadrantOptions" :key="'subtask-' + index + '-' + option.code">
                                <button
                                    type="button"
                                    @click="setSubtaskQuadrant(subtask, option)"
                                    :class="isSubtaskQuadrant(subtask, option)
                                        ? option.selectedClasses
                                        : 'border-light-outline-variant bg-light-surface-container hover:border-light-outline dark:border-dark-outline-variant dark:bg-dark-surface-container dark:hover:border-dark-outline'"
                                    :aria-pressed="isSubtaskQuadrant(subtask, option)"
                                    class="flex w-full flex-col gap-1 rounded border p-2.5 text-left transition-colors duration-state-change focus:outline-none focus:ring-2 focus:ring-light-primary dark:focus:ring-dark-primary"
                                >
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 font-label text-label-sm" :class="option.badgeClasses" x-text="option.code"></span>
                                        <span class="material-symbols-outlined text-title-md" :class="option.iconClasses" x-show="isSubtaskQuadrant(subtask, option)" x-cloak aria-hidden="true">check_circle</span>
                                    </span>
                                    <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface" x-text="option.title"></span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant" x-text="option.description"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- Form Footer -->
    <div class="flex flex-col-reverse gap-gutter-md sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-xl py-3 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest">
            Batal
        </a>

        <x-primary-button class="px-gutter-xl">
            {{ $submitLabel }}
        </x-primary-button>
    </div>
</form>
