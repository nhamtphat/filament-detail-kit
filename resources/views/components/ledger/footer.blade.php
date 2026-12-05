{{-- The card's closing line, e.g. "Còn phải thu": tinted when tone="primary"; green, red or muted text for tone="success" | "danger" | "gray". --}}
@props(['label', 'tone' => 'primary'])

<div {{ $attributes->class([
    'flex justify-between gap-3 rounded-b-xl border-t px-4 py-3 md:px-6 md:py-4 text-base font-bold tabular-nums',
    'border-primary-600/20 bg-primary-50 text-primary-700 dark:border-primary-400/20 dark:bg-primary-400/10 dark:text-primary-400' => $tone === 'primary',
    'border-gray-200 text-success-600 dark:border-white/10 dark:text-success-400' => $tone === 'success',
    'border-gray-200 text-danger-600 dark:border-white/10 dark:text-danger-400' => $tone === 'danger',
    'border-gray-200 text-gray-500 dark:border-white/10 dark:text-gray-400' => $tone === 'gray',
]) }}>
    <span>{{ $label }}</span>
    <span>{{ $slot }}</span>
</div>
