@props([
    'user' => null,
    'size' => 'md',
])

@php
    $user ??= auth()->user();

    $sizes = [
        'sm' => 'size-9 text-sm',
        'md' => 'size-16 text-xl',
        'lg' => 'size-24 text-3xl',
    ];

    $url = $user?->avatarUrl();
@endphp

{{-- Falls back to initials on crimson, which is what the admin showed before. --}}
<span {{ $attributes->class([
    'inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full',
    'border border-line' => (bool) $url,
    'bg-crimson font-semibold text-on-crimson' => ! $url,
    $sizes[$size] ?? $sizes['md'],
]) }}>
    @if ($url)
        <img src="{{ $url }}" alt="{{ $user?->name }}" class="size-full object-cover">
    @else
        {{ $user?->initials() }}
    @endif
</span>
