{{-- One event: a dot (tone success / primary / danger / warning / gray), the text, and a muted meta line (who · when). --}}
@props(['meta' => null, 'tone' => 'gray'])

<li {{ $attributes->class(['grid grid-cols-[0.625rem_1fr] gap-3 py-2 md:py-2.5']) }}>
    <span @class([
        'mt-1.5 size-2 rounded-full',
        'bg-success-500' => $tone === 'success',
        'bg-primary-500' => $tone === 'primary',
        'bg-danger-500' => $tone === 'danger',
        'bg-warning-500' => $tone === 'warning',
        'bg-gray-400 dark:bg-gray-500' => ! in_array($tone, ['success', 'primary', 'danger', 'warning'], true),
    ])></span>
    <div class="flex min-w-0 flex-col gap-0.5">
        <span class="text-sm break-words text-gray-950 dark:text-white">{{ $slot }}</span>
        @if (filled($meta))
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $meta }}</span>
        @endif
    </div>
</li>
