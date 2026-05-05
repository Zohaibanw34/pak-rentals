@props([
    'pulse' => false,
    'color' => 'cyan',
    'icon' => null
])

@php
    $colors = [
        'cyan' => 'border-[var(--color-accent-cyan)] text-[var(--color-accent-cyan)]',
        'purple' => 'border-[var(--color-accent-purple)] text-[var(--color-accent-purple)]',
        'pink' => 'border-[var(--color-accent-pink)] text-[var(--color-accent-pink)]',
        'green' => 'border-emerald-500 text-emerald-400',
        'red' => 'border-red-500 text-red-400',
        'yellow' => 'border-amber-500 text-amber-400'
    ];
    
    $colorClass = $colors[$color] ?? $colors['cyan'];
    $pulseClass = $pulse ? 'pr-badge-pulse' : '';
    
    $allClasses = trim("pr-badge $colorClass $pulseClass");
@endphp

<span {{ $attributes->merge(['class' => $allClasses]) }}>
    @if($pulse)
        <span class="w-2 h-2 rounded-full bg-current animate-pulse"></span>
    @endif
    
    @if($icon)
        <span>{{ $icon }}</span>
    @endif
    
    {{ $slot }}
</span>
