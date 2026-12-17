<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-1.5 rounded-full border border-transparent bg-light-error px-gutter-lg py-3 font-label text-label-lg text-light-on-error transition-colors duration-state-change hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-light-error focus:ring-offset-2 focus:ring-offset-light-background active:opacity-80 disabled:opacity-50 dark:bg-dark-error dark:text-dark-on-error dark:focus:ring-dark-error dark:focus:ring-offset-dark-background']) }}>
    {{ $slot }}
</button>
