@props([
    'animated' => false
])

@php
    $class = $animated ? 'pr-gradient-text-animated' : 'pr-gradient-text';
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</span>
