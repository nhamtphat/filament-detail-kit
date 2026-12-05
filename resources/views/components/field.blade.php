{{-- One label / value pair of <x-detail::fields>. Empty → muted "—". --}}
@props(['label'])

<dt class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</dt>
@if ($slot->hasActualContent())
    <dd {{ $attributes }}>{{ $slot }}</dd>
@else
    <dd {{ $attributes->class(['text-gray-500 dark:text-gray-400']) }}>—</dd>
@endif
