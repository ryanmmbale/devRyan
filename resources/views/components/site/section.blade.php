@props([
    'tone' => 'paper',
])

{{--
    Sections alternate between the page background and crimson. The `ctx-*`
    class re-points the semantic tokens, so everything inside picks up the
    right ink, line and surface colours without a per-tone variant.
--}}
<section {{ $attributes->class([
    'bg-paper text-text',
    'ctx-paper' => $tone === 'paper',
    'ctx-crimson' => $tone === 'crimson',
]) }}>
    <x-site.container class="py-20 md:py-28">
        {{ $slot }}
    </x-site.container>
</section>
