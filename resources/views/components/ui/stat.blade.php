@props([
    'label',
    'value',
    'meta' => null,
    'tone' => 'surface',
    'basis' => 'flex-[1_1_220px]',
])

{{-- A bento tile carrying one figure: label, Anton value, optional meta. --}}
<x-ui.tile :tone="$tone" {{ $attributes->class(['flex flex-col justify-between gap-4', $basis]) }}>
    <x-ui.eyebrow>{{ $label }}</x-ui.eyebrow>

    <x-ui.heading :level="3" size="tile-lg">{{ $value }}</x-ui.heading>

    @if ($meta)
        <p class="font-label text-sm tabular-nums text-muted">{{ $meta }}</p>
    @endif

    {{ $slot }}
</x-ui.tile>
