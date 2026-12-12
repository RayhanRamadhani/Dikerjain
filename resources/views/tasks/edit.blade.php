<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                {{ __('Edit Tugas') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Perbarui detail tugas dan subtugasnya.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            @include('tasks._form', [
                'task' => $task,
                'formAction' => route('tasks.update', $task),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </div>
</x-app-layout>
