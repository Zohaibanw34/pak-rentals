@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'iconPosition' => 'left',
    'loading' => false,
    'shimmer' => false
])

@php
    $baseClasses = 'pr-btn';
    $variantClass = 'pr-btn-' . $variant;
    
    $sizeClasses = [
        'sm' => 'text-xs px-3 py-2',
        'md' => 'text-sm px-6 py-3',
        'lg' => 'text-base px-8 py-4'
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
    
    $shimmerClass = $shimmer ? 'pr-shimmer' : '';
    
    $allClasses = trim("$baseClasses $variantClass $sizeClass $shimmerClass");
@endphp

<button {{ $attributes->merge(['class' => $allClasses, 'type' => 'button']) }}>
    @if($loading)
        <span class="pr-spinner" style="width: 16px; height: 16px; border-width: 2px;"></span>
    @else
        @if($icon && $iconPosition === 'left')
            <span class="mr-2">{{ $icon }}</span>
        @endif
        
        {{ $slot }}
        
        @if($icon && $iconPosition === 'right')
            <span class="ml-2">{{ $icon }}</span>
        @endif
    @endif
</button>
