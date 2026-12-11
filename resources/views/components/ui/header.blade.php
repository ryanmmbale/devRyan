@php
    $home = rtrim(route('home'), '/').'/';

    $links = [
        ['label' => __('Home'), 'href' => route('home'), 'current' => request()->routeIs('home')],
        ['label' => __('Work'), 'href' => route('projects'), 'current' => request()->routeIs('projects')],
        ['label' => __('Writing'), 'href' => route('writing'), 'current' => request()->routeIs('writing')],
        ['label' => __('About'), 'href' => $home.'#about', 'current' => false],
    ];
@endphp

<header x-data="{ open: false }" {{ $attributes->class(['relative']) }}>
    <x-ui.container class="flex flex-wrap items-center justify-between gap-4 py-6">
        <a href="{{ route('home') }}" wire:navigate aria-label="{{ config('app.name') }}, {{ __('home') }}" class="inline-flex min-h-[44px] items-center">
            <x-ui.logo :height="30" />
        </a>

        <div class="flex items-center gap-2">
            {{-- Desktop --}}
            <nav aria-label="{{ __('Primary') }}" class="hidden items-center gap-7 md:flex">
                @foreach ($links as $link)
                    <x-ui.nav-link :href="$link['href']" :current="$link['current']">{{ $link['label'] }}</x-ui.nav-link>
                @endforeach

                {{-- Only ever seen by a signed-in admin; visitors get the design as drawn. --}}
                @auth
                    <x-ui.pill :href="route('dashboard')" variant="primary" wire:navigate>{{ __('Dashboard') }}</x-ui.pill>
                @endauth

                <x-ui.pill :href="$home.'#contact'">{{ __('Contact') }}</x-ui.pill>
            </nav>

            <x-ui.theme-toggle />

            {{-- Mobile --}}
            <button
                type="button"
                x-on:click="open = ! open"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                aria-controls="site-mobile-nav"
                class="inline-flex size-11 shrink-0 items-center justify-center rounded-full border-2 border-ink text-ink md:hidden"
            >
                <span class="sr-only">{{ __('Toggle menu') }}</span>
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path x-show="! open" d="M4 7h16M4 12h16M4 17h16" />
                    <path x-cloak x-show="open" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    </x-ui.container>

    <nav
        id="site-mobile-nav"
        aria-label="{{ __('Primary') }}"
        x-cloak
        x-show="open"
        x-collapse
        x-on:click="open = false"
        class="md:hidden"
    >
        <x-ui.container class="flex flex-col items-start gap-2 border-t border-line py-4">
            @foreach ($links as $link)
                <x-ui.nav-link :href="$link['href']" :current="$link['current']" class="text-lg">{{ $link['label'] }}</x-ui.nav-link>
            @endforeach

            @auth
                <x-ui.pill :href="route('dashboard')" variant="primary" class="mt-2" wire:navigate>{{ __('Dashboard') }}</x-ui.pill>
            @endauth

            <x-ui.pill :href="$home.'#contact'" class="mt-2">{{ __('Contact') }}</x-ui.pill>
        </x-ui.container>
    </nav>
</header>
