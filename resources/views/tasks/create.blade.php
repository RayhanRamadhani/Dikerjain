<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                {{ __('Tugas Baru') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Isi detail tugas dan tambahkan subtugas kalau perlu.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            @include('tasks._form', [
                'task' => null,
                'formAction' => route('tasks.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Tugas',
            ])
        </div>
    </div>
</x-app-layout>
