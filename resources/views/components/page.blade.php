{{-- Root of a detail page. sticky-actions: leaves room for the summary's action bar pinned to the bottom on phones. --}}
@props(['stickyActions' => false])

<div {{ $attributes->class(['flex flex-col gap-4 md:gap-6', 'max-md:pb-24' => $stickyActions]) }}>
    {{ $slot }}
</div>
