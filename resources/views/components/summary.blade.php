{{--
    Top of a detail page: eyebrow (id · place), heading + status badge, and the main actions.
    sticky: on phones the actions become a bar pinned to the bottom (pair with <x-detail::page sticky-actions>).
    In that bar an action wrapped in .shrink-0 keeps its size, labelled buttons fill the rest;
    fill: every action but the last shares the width equally.
    The default slot sits under the header, e.g. <x-detail::stats>.
--}}
@props(['eyebrow' => null, 'heading', 'badge' => null, 'badgeColor' => 'gray', 'sticky' => false, 'fill' => false, 'actions' => null])

<section {{ $attributes->class(['rounded-xl bg-white shadow-xs ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10']) }}>
    <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-4 pb-3 md:px-6 md:pt-5 md:pb-4">
        <div class="flex min-w-0 flex-col gap-1.5">
            @if (filled($eyebrow))
                <span class="font-mono text-xs text-gray-500 dark:text-gray-400">{{ $eyebrow }}</span>
            @endif
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $heading }}</h2>
                @if (filled($badge))
                    <x-filament::badge :color="$badgeColor">{{ $badge }}</x-filament::badge>
                @endif
            </div>
        </div>

        @if ($actions?->hasActualContent())
            <div @class([
                'flex items-center gap-2',
                'max-md:fixed max-md:inset-x-0 max-md:bottom-0 max-md:z-30 max-md:border-t max-md:border-gray-200 max-md:bg-white max-md:px-4 max-md:pt-3 max-md:pb-[max(0.75rem,env(safe-area-inset-bottom))] max-md:dark:border-white/10 max-md:dark:bg-gray-900 max-md:[&>*:not(.shrink-0)_.fi-btn]:w-full max-md:[&_.fi-btn]:whitespace-nowrap max-md:[&_.fi-icon-btn]:size-10 max-md:[&_.fi-icon-btn]:m-0 max-md:[&_.fi-icon-btn]:rounded-lg max-md:[&_.fi-icon-btn]:bg-white max-md:[&_.fi-icon-btn]:shadow-xs max-md:[&_.fi-icon-btn]:ring-1 max-md:[&_.fi-icon-btn]:ring-gray-950/10 max-md:dark:[&_.fi-icon-btn]:bg-white/5 max-md:dark:[&_.fi-icon-btn]:ring-white/20' => $sticky,
                'max-md:[&>*:not(:last-child)]:flex-auto' => $sticky && $fill,
            ])>
                {{ $actions }}
            </div>
        @endif
    </div>

    @if ($slot->hasActualContent())
        <div class="border-t border-gray-200 dark:border-white/10">{{ $slot }}</div>
    @endif
</section>
