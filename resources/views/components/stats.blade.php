{{-- A strip of <x-detail::stat> cells under a summary: 2 per row on phones, 4 from md. --}}
<dl {{ $attributes->class(['grid grid-cols-2 overflow-hidden rounded-b-xl md:grid-cols-4']) }}>
    {{ $slot }}
</dl>
