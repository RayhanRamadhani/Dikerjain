@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-label text-label-lg text-light-on-surface dark:text-dark-on-surface']) }}>
    {{ $value ?? $slot }}
</label>
