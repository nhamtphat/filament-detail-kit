{{-- A white card. With a heading (or header actions) it gets a header row; collapsible adds a chevron that hides the body. --}}
@props(['heading' => null, 'icon' => null, 'collapsible' => false, 'collapseLabel' => 'Thu gọn', 'actions' => null])

<section {{ $attributes->class(['rounded-xl bg-white shadow-xs ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10']) }} @if ($collapsible) x-data="{ open: true }" @endif>
    @if (filled($heading) || $actions?->hasActualContent() || $collapsible)
        <header class="flex items-center justify-between gap-3 border-b border-gray-200 px-4 py-3 md:px-6 md:py-4 dark:border-white/10">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-gray-950 dark:text-white">
                @if ($icon)
                    <x-filament::icon :icon="$icon" class="size-5 text-gray-400" />
                @endif
                {{ $heading }}
            </h3>
            @if ($actions?->hasActualContent() || $collapsible)
                <div class="flex items-center gap-3">
                    {{ $actions }}
                    @if ($collapsible)
                        <x-filament::icon-button icon="heroicon-m-chevron-up" color="gray" size="sm" :label="$collapseLabel" x-on:click="open = ! open" x-bind:class="open || 'rotate-180'" />
                    @endif
                </div>
            @endif
        </header>
    @endif

    @if ($collapsible)
        <div x-show="open">{{ $slot }}</div>
    @else
        {{ $slot }}
    @endif
</section>
