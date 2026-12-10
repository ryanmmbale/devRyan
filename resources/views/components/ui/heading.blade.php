@props([
    'level' => 2,
    'size' => 'section',
])

@php
    $sizes = [
        // Hero headline.
        'hero' => 'text-[clamp(3.5rem,8vw,7.5rem)] leading-[0.95]',
        // Contact headline.
        'display' => 'text-[clamp(3.25rem,7vw,6.5rem)] leading-[0.95]',
        // Section headings.
        'section' => 'text-[clamp(2.5rem,6vw,4rem)] leading-none',
        // Statement tiles, e.g. "Kenya".
        'tile-lg' => 'text-[clamp(2.25rem,4vw,2.75rem)] leading-none',
        // Work list entries.
        'item' => 'text-[clamp(1.75rem,4vw,2.375rem)] leading-tight',
        // Tile headings.
        'tile' => 'text-[clamp(1.75rem,3vw,2rem)] leading-[1.05]',
        // Post cards and footer links.
        'card' => 'text-[1.75rem] leading-[1.1]',
    ];

    $classes = 'font-display font-normal uppercase tracking-[0.01em] text-ink '.($sizes[$size] ?? $sizes['section']);
@endphp

<h{{ $level }} {{ $attributes->class($classes) }}>{{ $slot }}</h{{ $level }}>
