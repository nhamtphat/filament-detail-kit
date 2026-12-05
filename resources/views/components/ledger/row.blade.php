{{-- One ledger line: label, muted hint after it, amount on the right. total: the bold line under a rule. --}}
@props(['label', 'hint' => null, 'amount' => null, 'total' => false])

<div {{ $attributes->class([
    'flex justify-between gap-3',
    'py-1.5 md:py-2' => ! $total,
    'mt-1 border-t border-gray-200 pt-3 pb-2 font-semibold dark:border-white/10' => $total,
]) }}>
    <span>{{ $label }}@if (filled($hint))<span class="ms-1.5 text-gray-500 dark:text-gray-400">{{ $hint }}</span>@endif</span>
    <span class="shrink-0">{{ $amount }}</span>
</div>
