@props([
    'as' => 'div',
    'tone' => 'surface',
])

{{--
    Bento tile. `tone` re-points the semantic tokens for its subtree, so the
    eyebrow, heading and chips inside need no tone-specific classes. Layout
    (flex direction, gap, justification) is left to the caller so nothing here
    competes with the classes a usage passes in.
--}}
<{{ $as }} {{ $attributes->class([
    'box-border rounded-tile px-6 py-7 sm:px-8',
    'bg-surface' => $tone === 'surface',
    'ctx-orange bg-orange' => $tone === 'orange',
    'ctx-paper bg-paper' => $tone === 'paper',
]) }}>
    {{ $slot }}
</{{ $as }}>
