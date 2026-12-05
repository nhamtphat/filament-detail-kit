{{--
    A ledger line whose slot holds sub-rows (<x-detail::ledger.sub-row>): tapping the line folds them.
    No sub-rows → a plain line. hint sits next to the chevron (e.g. "3 giao dịch").
--}}
@props(['label', 'hint' => null, 'amount' => null, 'open' => false])

@php($hasRows = $slot->hasActualContent())

<div {{ $attributes }} x-data="{ open: @js((bool) $open) }">
    <button type="button" @if ($hasRows) x-on:click="open = ! open" x-bind:aria-expanded="open" @endif class="flex w-full justify-between gap-3 py-1.5 text-left md:py-2">
        <span class="flex items-center">{{ $label }}
            @if ($hasRows)
                <span class="ms-1.5 inline-flex items-center gap-0.5 text-gray-500 dark:text-gray-400">{{ $hint }}<x-filament::icon icon="heroicon-m-chevron-down" class="size-4 transition-transform" x-bind:class="open && 'rotate-180'" /></span>
            @endif
        </span>
        <span class="shrink-0">{{ $amount }}</span>
    </button>
    @if ($hasRows)
        <div x-show="open" x-cloak class="mb-2 ms-1 flex flex-col border-s-2 border-gray-200 dark:border-white/15">
            {{ $slot }}
        </div>
    @endif
</div>
