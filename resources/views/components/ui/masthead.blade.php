{{-- Header plus page title, for everything that is not the one-page home. --}}
<section {{ $attributes->class(['ctx-paper bg-paper text-text']) }}>
    <x-ui.header />

    <x-ui.container class="flex flex-col gap-6 py-16 md:py-20">
        {{ $slot }}
    </x-ui.container>
</section>
