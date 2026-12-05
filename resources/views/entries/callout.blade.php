<div {{ $getExtraAttributeBag() }}>
    <x-detail::callout :label="$getLabel()" :tone="$getTone()">{{ $getState() }}</x-detail::callout>
</div>
