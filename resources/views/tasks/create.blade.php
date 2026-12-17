<x-app-layout>
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
        <header class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Tugas Baru</h1>
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Isi detail tugas atau minta Asisten AI menyusunnya untukmu.
                </p>
            </div>

            <x-mascot name="biawak_task" class="hidden h-24 w-auto shrink-0 drop-shadow-[0_12px_24px_rgba(37,99,235,0.16)] sm:block" width="429" height="480" />
        </header>

        @if (session('status'))
            <div class="rounded-lg border border-light-success/30 bg-light-success-container px-gutter-md py-3 font-body text-body-sm text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-light-warning/30 bg-light-warning-container px-gutter-md py-3 font-body text-body-sm text-light-on-warning-container dark:border-dark-warning/30 dark:bg-dark-warning-container dark:text-dark-on-warning-container">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-7 xl:col-span-8">
                @include('tasks._form', [
                    'task' => null,
                    'formAction' => route('tasks.store'),
                    'formMethod' => 'POST',
                    'submitLabel' => 'Simpan Tugas',
                ])
            </div>

            <aside class="min-w-0 lg:sticky lg:top-20 lg:col-span-5 lg:h-[calc(100vh-6rem)] xl:col-span-4">
                @include('tasks._ai-assistant', [
                    'aiMessages' => $aiMessages,
                    'aiPlan' => $aiPlan,
                ])
            </aside>
        </div>
    </div>
</x-app-layout>
