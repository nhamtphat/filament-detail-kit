{{-- Label / value pairs (<x-detail::field>) inside a card. --}}
<dl {{ $attributes->class(['grid grid-cols-[6rem_1fr] items-center gap-x-3 gap-y-2 md:gap-y-3 px-4 py-3 md:px-6 md:py-4 text-sm text-gray-950 dark:text-white']) }}>
    {{ $slot }}
</dl>
