@props([
    'href' => null,
    'size' => 'sm',
])

@php
    $sizes = [
        'sm' => 'min-h-[44px] px-[18px]',
        'md' => 'min-h-[48px] px-5',
    ];

    $classes = 'inline-flex items-center justify-center rounded-full border-2 border-ink font-semibold text-ink no-underline transition-transform duration-150 ease-out hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none motion-reduce:hover:translate-y-0 '.($sizes[$size] ?? $sizes['sm']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <span {{ $attributes->class($classes) }}>{{ $slot }}</span>
@endif
