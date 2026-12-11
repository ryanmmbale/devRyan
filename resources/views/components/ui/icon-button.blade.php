@props([
    'href' => null,
    'size' => 'md',
    'label' => null,
])

{{--
    The round outline control used across both surfaces: theme switcher, mobile
    menu, preview, search. Renders an anchor when given an href, a button
    otherwise. Pass the icon in the slot and the accessible name as `label`.
--}}
@php
    $sizes = [
        'sm' => 'size-9',
        'md' => 'size-11',
    ];

    $classes = 'relative inline-flex shrink-0 items-center justify-center rounded-full border-2 border-ink text-ink transition-transform duration-150 ease-out hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none motion-reduce:hover:translate-y-0 '
        .($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($label)
            <span class="sr-only">{{ $label }}</span>
        @endif

        {{ $slot }}
    </a>
@else
    <button type="{{ $attributes->get('type', 'button') }}" {{ $attributes->except('type')->class($classes) }}>
        @if ($label)
            <span class="sr-only">{{ $label }}</span>
        @endif

        {{ $slot }}
    </button>
@endif
