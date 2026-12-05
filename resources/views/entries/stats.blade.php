<div {{ $getExtraAttributeBag()->class(['rounded-xl bg-white shadow-xs ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10']) }}>
    {{-- Filament injects public methods as Blade variables ($stats, $getStats): locals use a detail prefix. --}}
    <x-detail::stats class="rounded-t-xl">
        @foreach ($getStats() as $detailStat)
            <x-detail::stat :label="$detailStat['label']" :tone="$detailStat['tone'] ?? null">{{ $detailStat['value'] }}</x-detail::stat>
        @endforeach
    </x-detail::stats>
</div>
