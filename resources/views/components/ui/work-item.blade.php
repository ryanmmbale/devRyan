@props([
    'index',
    'name',
    'summary' => null,
    'stack' => null,
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<li class="border-b border-line">
    <{{ $tag }}
        @if ($href) href="{{ $href }}" @endif
        {{ $attributes->class([
            'flex flex-wrap items-baseline gap-x-8 gap-y-2 py-8 text-ink no-underline',
            'group transition-opacity duration-150 hover:opacity-80 motion-reduce:transition-none' => (bool) $href,
        ]) }}
    >
        <div class="w-12 font-label text-sm font-semibold tabular-nums text-muted">{{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}</div>

        <div class="flex flex-[1_1_360px] flex-col gap-1.5">
            <x-ui.heading :level="3" size="item" class="group-hover:underline">{{ $name }}</x-ui.heading>

            @if ($summary)
                <p class="text-[1.0625rem] leading-relaxed text-text">{{ $summary }}</p>
            @endif
        </div>

        @if ($stack)
            <div class="font-label text-eyebrow text-muted">{{ $stack }}</div>
        @endif
    </{{ $tag }}>
</li>
