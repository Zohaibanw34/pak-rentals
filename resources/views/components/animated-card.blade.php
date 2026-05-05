@props([
    'animation' => 'fade-up',
    'delay' => '0',
    'hover' => 'lift',
    'glow' => false,
    'magnetic' => false,
    'tilt' => false
])

@php
    $classes = 'pr-glass-card';
    
    // Add animation class
    $animationClass = 'pr-' . $animation;
    
    // Add delay class
    $delayClass = $delay > 0 ? 'pr-delay-' . $delay : '';
    
    // Add hover effect
    $hoverClass = $hover ? 'pr-hover-' . $hover : '';
    
    // Add special effects
    if ($glow) $classes .= ' pr-hover-glow';
    if ($magnetic) $classes .= ' pr-magnetic';
    if ($tilt) $classes .= ' pr-tilt';
    
    $allClasses = trim("$classes $animationClass $delayClass $hoverClass");
@endphp

<div {{ $attributes->merge(['class' => $allClasses]) }}>
    {{ $slot }}
</div>
