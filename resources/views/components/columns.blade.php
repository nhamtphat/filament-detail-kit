{{-- Two columns on large screens: main (3/5) and aside (2/5), stacked below lg. --}}
@props(['main' => null, 'aside' => null])

<div {{ $attributes->class(['grid grid-cols-1 items-start gap-4 md:gap-6 lg:grid-cols-5']) }}>
    <div class="flex min-w-0 flex-col gap-4 md:gap-6 lg:col-span-3">{{ $main }}</div>
    <div class="flex min-w-0 flex-col gap-4 md:gap-6 lg:col-span-2">{{ $aside }}</div>
</div>
