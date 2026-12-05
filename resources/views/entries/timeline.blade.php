@php($detailItems = $getItems())

@if ($detailItems)
    <div {{ $getExtraAttributeBag() }}>
        <x-detail::card :heading="$getLabel()" :icon="$getIcon()" :collapsible="$isCollapsible()">
            <x-detail::timeline>
                @foreach ($detailItems as $detailItem)
                    <x-detail::timeline.item :meta="$detailItem['meta'] ?? null" :tone="$detailItem['tone'] ?? 'gray'">{{ $detailItem['text'] }}</x-detail::timeline.item>
                @endforeach
            </x-detail::timeline>
        </x-detail::card>
    </div>
@endif
