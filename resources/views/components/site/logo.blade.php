@props([
    // `auto` follows the theme; `on-dark` always uses the light-ink mark, for
    // crimson tiles and other dark surfaces in both themes.
    'variant' => 'auto',
    'height' => 30,
])

@php
    // The artwork is 2020 × 381.
    $width = (int) round($height * (2020 / 381));
@endphp

@if ($variant === 'on-dark')
    <img
        src="{{ asset('images/logo-dark.png') }}"
        alt="{{ config('app.name') }}"
        width="{{ $width }}"
        height="{{ $height }}"
        {{ $attributes->class(['block w-auto max-w-full']) }}
        style="height: {{ $height }}px"
    >
@else
    <img
        src="{{ asset('images/logo-light.png') }}"
        alt="{{ config('app.name') }}"
        width="{{ $width }}"
        height="{{ $height }}"
        {{ $attributes->class(['block w-auto max-w-full dark:hidden']) }}
        style="height: {{ $height }}px"
    >
    <img
        src="{{ asset('images/logo-dark.png') }}"
        alt=""
        aria-hidden="true"
        width="{{ $width }}"
        height="{{ $height }}"
        {{ $attributes->class(['hidden w-auto max-w-full dark:block']) }}
        style="height: {{ $height }}px"
    >
@endif
