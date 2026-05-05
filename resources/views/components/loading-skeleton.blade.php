@props([
    'type' => 'text',
    'count' => 1,
    'height' => null
])

@php
    $heights = [
        'text' => 'h-4',
        'title' => 'h-8',
        'card' => 'h-64',
        'avatar' => 'h-12 w-12 rounded-full',
        'button' => 'h-10'
    ];
    
    $heightClass = $height ?? $heights[$type] ?? 'h-4';
@endphp

<div class="space-y-3">
    @for($i = 0; $i < $count; $i++)
        <div {{ $attributes->merge(['class' => "pr-skeleton $heightClass"]) }}></div>
    @endfor
</div>
