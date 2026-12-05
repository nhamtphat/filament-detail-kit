{{--
    A labelled note with an optional action on the right. Empty → muted "—".
    tone="danger": tinted box and bold red text, for notes staff must not miss. meta: a muted line under the text (who · when).
--}}
@props(['label', 'tone' => null, 'meta' => null, 'actions' => null])

@php($empty = ! $slot->hasActualContent())

<div {{ $attributes->class([
    'flex items-start gap-3 rounded-xl px-4 py-3 md:px-6 md:py-4 ring-1',
    'bg-danger-50 ring-danger-600/20 dark:bg-danger-400/10 dark:ring-danger-400/30' => $tone === 'danger',
    'bg-white shadow-xs ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10' => $tone !== 'danger',
]) }}>
    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</span>
        <span @class([
            'text-sm whitespace-pre-line',
            'text-gray-500 dark:text-gray-400' => $empty,
            'font-semibold text-danger-600 dark:text-danger-400' => ! $empty && $tone === 'danger',
            'text-gray-950 dark:text-white' => ! $empty && $tone !== 'danger',
        ])>@if ($empty)—@else{{ $slot }}@endif</span>
        @if (filled($meta))
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $meta }}</span>
        @endif
    </div>
    {{ $actions }}
</div>
