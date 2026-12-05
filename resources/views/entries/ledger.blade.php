@php($detailFooter = $getFooter())

<div {{ $getExtraAttributeBag() }}>
    <x-detail::card :heading="$getLabel()" :icon="$getIcon()">
        <x-detail::ledger>
            @foreach ($getRows() as $detailRow)
                <x-detail::ledger.row :label="$detailRow['label']" :hint="$detailRow['hint'] ?? null" :amount="$detailRow['amount'] ?? null" :total="$detailRow['total'] ?? false" />
            @endforeach
        </x-detail::ledger>
        @if ($detailFooter)
            <x-detail::ledger.footer :label="$detailFooter['label']" :tone="$detailFooter['tone'] ?? 'primary'">{{ $detailFooter['value'] }}</x-detail::ledger.footer>
        @endif
    </x-detail::card>
</div>
