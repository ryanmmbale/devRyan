{{-- Header plus page title, for everything that is not the one-page home. --}}
<section {{ $attributes->class(['ctx-paper bg-paper text-text']) }}>
    <x-site.header />

    <x-site.container class="flex flex-col gap-6 py-16 md:py-20">
        {{ $slot }}
    </x-site.container>
</section>
