<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-md border border-gray-700 bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-200 shadow-sm transition duration-150 ease-in-out hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-900 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
