@php
    $task = $task ?? null;

    $isImportant = filter_var(old('is_important', $task?->is_important ?? false), FILTER_VALIDATE_BOOLEAN);
    $isUrgent = filter_var(old('is_urgent', $task?->is_urgent ?? false), FILTER_VALIDATE_BOOLEAN);
    $deadlineValue = old('deadline', $task?->deadline?->format('Y-m-d\TH:i'));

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
    x-data="{
        subtasks: @js($subtaskRows),
        isImportant: {{ $isImportant ? 'true' : 'false' }},
        isUrgent: {{ $isUrgent ? 'true' : 'false' }},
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
        quadrant(important, urgent) {
            if (important && urgent) {
                return {
                    label: 'Q1',
                    description: 'Kerjakan sekarang',
                    classes: 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                };
            }

            if (important) {
                return {
                    label: 'Q2',
                    description: 'Jadwalkan',
                    classes: 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300',
                };
            }

            if (urgent) {
                return {
                    label: 'Q3',
                    description: 'Delegasikan',
                    classes: 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                };
            }

            return {
                label: 'Q4',
                description: 'Buang / nanti',
                classes: 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
            };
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
                    name="description"
                    rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100 dark:placeholder:text-gray-500"
                    placeholder="Catatan singkat tentang tugas ini..."
                >{{ old('description', $task?->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <x-input-label for="deadline" :value="__('Deadline (opsional)')" />
                    <x-text-input
                        id="deadline"
                        name="deadline"
                        type="datetime-local"
                        class="mt-1 block w-full"
                        :value="$deadlineValue"
                    />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Kosongkan kalau tugas ini belum punya tenggat.
                    </p>
                    <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <x-input-label :value="__('Prioritas Eisenhower')" />
                        <span
                            class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                            :class="quadrant(isImportant, isUrgent).classes"
                            x-text="quadrant(isImportant, isUrgent).label + ' - ' + quadrant(isImportant, isUrgent).description"
                        ></span>
                    </div>

                    <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-50 dark:border-white/10 dark:text-gray-300 dark:hover:bg-gray-800">
                            <input type="hidden" name="is_important" value="0">
                            <input
                                type="checkbox"
                                name="is_important"
                                value="1"
                                x-model="isImportant"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                            >
                            <span>Penting</span>
                        </label>

                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-50 dark:border-white/10 dark:text-gray-300 dark:hover:bg-gray-800">
                            <input type="hidden" name="is_urgent" value="0">
                            <input
                                type="checkbox"
                                name="is_urgent"
                                value="1"
                                x-model="isUrgent"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                            >
                            <span>Mendesak</span>
                        </label>
                    </div>
                </div>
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
                        Pecah tugas jadi langkah kecil. Tiap subtugas punya prioritasnya sendiri.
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

                        <div class="mt-3 flex flex-wrap items-center gap-4">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="hidden" x-bind:name="`subtasks[${index}][is_important]`" value="0">
                                <input
                                    type="checkbox"
                                    x-bind:name="`subtasks[${index}][is_important]`"
                                    value="1"
                                    x-model="subtask.is_important"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                                >
                                <span>Penting</span>
                            </label>

                            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="hidden" x-bind:name="`subtasks[${index}][is_urgent]`" value="0">
                                <input
                                    type="checkbox"
                                    x-bind:name="`subtasks[${index}][is_urgent]`"
                                    value="1"
                                    x-model="subtask.is_urgent"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                                >
                                <span>Mendesak</span>
                            </label>

                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                                :class="quadrant(subtask.is_important, subtask.is_urgent).classes"
                                x-text="quadrant(subtask.is_important, subtask.is_urgent).label + ' - ' + quadrant(subtask.is_important, subtask.is_urgent).description"
                            ></span>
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
