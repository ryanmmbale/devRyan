@props([
    'variant' => 'primary',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center rounded-full px-7 text-[1.0625rem] no-underline transition-transform duration-150 ease-out min-h-[52px] hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none motion-reduce:hover:translate-y-0';

    $variants = [
        'primary' => 'bg-orange text-on-orange font-bold',
        'outline' => 'border-2 border-ink text-ink font-semibold',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $attributes->get('type', 'button') }}" {{ $attributes->except('type')->class($classes) }}>{{ $slot }}</button>
@endif
