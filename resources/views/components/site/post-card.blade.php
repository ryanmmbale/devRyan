@props([
    'title',
    'summary' => null,
    'date' => null,
    'readingTime' => null,
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'div';
    $meta = array_filter([$date, $readingTime]);
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class([
        'flex flex-col gap-3.5 rounded-card border border-line bg-surface p-7 text-text no-underline',
        'group transition-transform duration-150 ease-out hover:-translate-y-0.5 motion-reduce:transition-none motion-reduce:hover:translate-y-0' => (bool) $href,
    ]) }}
>
    @if ($meta)
        <span class="font-mono text-eyebrow text-muted">{{ implode(' · ', $meta) }}</span>
    @endif

    <x-site.heading :level="3" size="card" class="group-hover:underline">{{ $title }}</x-site.heading>

    @if ($summary)
        <p class="text-base leading-relaxed">{{ $summary }}</p>
    @endif
</{{ $tag }}>
