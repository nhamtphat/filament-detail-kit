{{--
    A sub-row of <x-detail::ledger.group>, rendered as a button: pass wire:click / wire:key as attributes.
    Slot = muted description on the left; amount and a status word (toned success / warning / danger) on the right.
--}}
@props(['amount' => null, 'status' => null, 'tone' => null])

<button type="button" {{ $attributes->class(['flex w-full items-center justify-between gap-3 rounded-e-md py-1.5 ps-3 pe-2 text-left text-xs transition hover:bg-gray-50 focus-visible:bg-gray-50 focus-visible:outline-none md:ps-4 dark:hover:bg-white/5 dark:focus-visible:bg-white/5']) }}>
    <span class="min-w-0 sm:truncate text-gray-500 dark:text-gray-400">{{ $slot }}</span>
    <span class="flex shrink-0 items-center gap-3">
        <span class="text-sm">{{ $amount }}</span>
        @if (filled($status))
            <span @class([
                'w-16 text-end font-medium',
                'text-success-600 dark:text-success-400' => $tone === 'success',
                'text-warning-600 dark:text-warning-400' => $tone === 'warning',
                'text-danger-600 dark:text-danger-400' => $tone === 'danger',
                'text-gray-500 dark:text-gray-400' => ! in_array($tone, ['success', 'warning', 'danger'], true),
            ])>{{ $status }}</span>
        @endif
    </span>
</button>
