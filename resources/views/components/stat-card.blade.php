@props([
    'title' => '',
    'value' => '',
    'icon' => '📊',
    'color' => 'cyan',
    'trend' => null,
    'delay' => '0'
])

@php
    $colors = [
        'cyan' => [
            'border' => 'border-t-[var(--color-accent-cyan)]',
            'text' => 'text-[var(--color-accent-cyan)]',
            'shadow' => 'shadow-[0_0_20px_rgba(0,242,254,0.1)]'
        ],
        'purple' => [
            'border' => 'border-t-[var(--color-accent-purple)]',
            'text' => 'text-[var(--color-accent-purple)]',
            'shadow' => 'shadow-[0_0_20px_rgba(161,140,209,0.1)]'
        ],
        'pink' => [
            'border' => 'border-t-[var(--color-accent-pink)]',
            'text' => 'text-[var(--color-accent-pink)]',
            'shadow' => 'shadow-[0_0_20px_rgba(251,194,235,0.1)]'
        ]
    ];
    
    $colorScheme = $colors[$color] ?? $colors['cyan'];
    $delayClass = $delay > 0 ? 'pr-delay-' . $delay : '';
@endphp

<div class="pr-glass p-6 rounded-2xl border-t-2 {{ $colorScheme['border'] }} {{ $colorScheme['shadow'] }} relative overflow-hidden group pr-fade-up {{ $delayClass }}">
    <!-- Background Icon -->
    <div class="absolute -right-4 -bottom-4 text-6xl opacity-5 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500">
        {{ $icon }}
    </div>
    
    <!-- Icon Badge -->
    <div class="flex items-center justify-between mb-4 relative z-10">
        <div class="w-12 h-12 rounded-xl bg-black/5 dark:bg-white/5 flex items-center justify-center text-2xl border border-black/10 dark:border-white/10 group-hover:border-[var(--color-border-glow)] transition-colors">
            {{ $icon }}
        </div>
        
        @if($trend)
            <span class="text-xs font-bold {{ $trend > 0 ? 'text-emerald-400' : 'text-red-400' }}">
                {{ $trend > 0 ? '↑' : '↓' }} {{ abs($trend) }}%
            </span>
        @endif
    </div>
    
    <!-- Value -->
    <div class="text-4xl font-bold {{ $colorScheme['text'] }} mb-1 relative z-10 drop-shadow-[0_0_10px_currentColor]" data-count="{{ $value }}">
        0
    </div>
    
    <!-- Title -->
    <div class="text-[14px] font-medium text-[var(--color-text-secondary)] tracking-wide uppercase relative z-10">
        {{ $title }}
    </div>
    
    {{ $slot }}
</div>
