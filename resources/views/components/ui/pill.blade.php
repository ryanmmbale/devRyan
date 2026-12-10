@props([
    'href' => null,
    'size' => 'sm',
    'variant' => 'outline',
])

@php
    $sizes = [
        'sm' => 'min-h-[44px] px-[18px]',
        'md' => 'min-h-[48px] px-5',
    ];

    // Both keep a 2px border so an outline and a filled pill line up side by side.
    $variants = [
        'outline' => 'border-2 border-ink text-ink',
        'primary' => 'border-2 border-orange bg-orange text-on-orange',
    ];

    $classes = 'inline-flex items-center justify-center rounded-full font-semibold no-underline transition-transform duration-150 ease-out hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none motion-reduce:hover:translate-y-0 '
        .($variants[$variant] ?? $variants['outline']).' '
        .($sizes[$size] ?? $sizes['sm']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <span {{ $attributes->class($classes) }}>{{ $slot }}</span>
@endif
