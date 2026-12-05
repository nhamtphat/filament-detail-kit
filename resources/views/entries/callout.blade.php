<div {{ $getExtraAttributeBag() }}>
    <x-detail::callout :label="$getLabel()" :tone="$getTone()" :meta="$getCaption()">{{ $getState() }}</x-detail::callout>
</div>
