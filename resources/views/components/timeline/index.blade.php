{{-- Activity list: one <x-detail::timeline.item> per event. --}}
<ol {{ $attributes->class(['flex flex-col px-4 py-2 md:px-6 md:py-3']) }}>
    {{ $slot }}
</ol>
