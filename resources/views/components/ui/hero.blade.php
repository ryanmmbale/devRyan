@props([
    'splash' => true,
])

{{--
    The hero owns the splash cursor: the canvas covers the whole section
    (header included) and sits above the text, which is how the dye reads as
    washing over the headline. `resources/js/site.js` only boots it on
    fine-pointer devices that do not ask for reduced motion.
--}}
<section
    id="top"
    @if ($splash) data-splash-host @endif
    {{ $attributes->class(['ctx-paper relative overflow-hidden bg-paper text-text']) }}
>
    @if ($splash)
        <canvas data-splash-canvas aria-hidden="true" class="pointer-events-none absolute inset-0 z-5 block size-full"></canvas>
    @endif

    <x-ui.header />

    <x-ui.container class="relative flex flex-col gap-8 py-20 pb-24 md:py-24 md:pb-28">
        {{ $slot }}
    </x-ui.container>

    @isset($tools)
        <div class="relative border-t border-line">
            <x-ui.container class="flex flex-wrap gap-x-10 gap-y-3 py-5 font-label text-sm font-semibold text-muted">
                {{ $tools }}
            </x-ui.container>
        </div>
    @endisset
</section>
