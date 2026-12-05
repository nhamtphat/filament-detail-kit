{{--
    One cell of <x-detail::stats>. A toned value (primary / success / danger) is the headline figure.
    ponytail: hairlines are right + bottom box-shadows clipped by the strip's overflow-hidden, so any cell count lines up without per-cell border rules.
--}}
@props(['label', 'tone' => null])

@php
    $toneClass = match ($tone) {
        'primary' => 'text-base font-bold text-primary-600 dark:text-primary-400',
        'success' => 'text-base font-bold text-success-600 dark:text-success-400',
        'danger' => 'text-base font-bold text-danger-600 dark:text-danger-400',
        default => 'text-sm font-semibold text-gray-950 dark:text-white',
    };
@endphp

<div {{ $attributes->class(['flex flex-col gap-1 px-4 py-3 md:px-6 md:py-4 shadow-[1px_0_0_0_var(--color-gray-200),0_1px_0_0_var(--color-gray-200)] dark:shadow-[1px_0_0_0_rgb(255_255_255/0.1),0_1px_0_0_rgb(255_255_255/0.1)]']) }}>
    <dt class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</dt>
    <dd class="{{ $toneClass }} tabular-nums">{{ $slot }}</dd>
</div>
