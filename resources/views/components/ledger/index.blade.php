{{--
    Money (or count) lines inside a card: <x-detail::ledger.row>, <x-detail::ledger.group> for a line with
    expandable sub-rows. <x-detail::ledger.footer> goes after the ledger, as the card's last child.
--}}
<div {{ $attributes->class(['flex flex-col px-4 pt-2 pb-3 md:px-6 md:pt-3 md:pb-4 text-sm text-gray-950 tabular-nums dark:text-white']) }}>
    {{ $slot }}
</div>
