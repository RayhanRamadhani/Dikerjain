<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                {{ __('Tugas Baru') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Isi detail tugas atau minta Asisten AI menyusunnya untukmu.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4">
                @if (session('status'))
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] xl:grid-cols-[minmax(0,1fr)_26rem]">
                    <div class="min-w-0">
                        @include('tasks._form', [
                            'task' => null,
                            'formAction' => route('tasks.store'),
                            'formMethod' => 'POST',
                            'submitLabel' => 'Simpan Tugas',
                        ])
                    </div>

                    <aside class="min-w-0 lg:sticky lg:top-20 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto">
                        @include('tasks._ai-assistant', [
                            'aiMessages' => $aiMessages,
                            'aiPlan' => $aiPlan,
                        ])
                    </aside>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
