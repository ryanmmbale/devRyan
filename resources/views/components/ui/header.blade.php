@php
    $home = rtrim(route('home'), '/').'/';

    $links = [
        ['label' => __('Home'), 'href' => route('home'), 'current' => request()->routeIs('home')],
        ['label' => __('Work'), 'href' => route('projects'), 'current' => request()->routeIs('projects')],
        ['label' => __('Writing'), 'href' => route('writing'), 'current' => request()->routeIs('writing')],
        ['label' => __('About'), 'href' => $home.'#about', 'current' => false],
    ];
@endphp

<header {{ $attributes->class(['relative']) }}>
    <x-ui.container class="flex flex-wrap items-center justify-between gap-4 py-6">
        <a href="{{ route('home') }}" wire:navigate aria-label="{{ config('app.name') }}, {{ __('home') }}" class="inline-flex min-h-[44px] items-center">
            <x-ui.logo :height="30" />
        </a>

        <div class="flex items-center gap-2">
            {{-- Desktop --}}
            <nav aria-label="{{ __('Primary') }}" class="hidden items-center gap-7 lg:flex">
                @foreach ($links as $link)
                    <x-ui.nav-link :href="$link['href']" :current="$link['current']">{{ $link['label'] }}</x-ui.nav-link>
                @endforeach

                {{-- Only ever seen by a signed-in admin; visitors get the design as drawn. --}}
                @auth
                    <x-ui.pill :href="route('dashboard')" variant="primary" wire:navigate>{{ __('Dashboard') }}</x-ui.pill>
                @endauth

                <x-ui.pill :href="$home.'#contact'">{{ __('Contact') }}</x-ui.pill>
            </nav>

            {{-- The bottom bar carries the public links, but not this one — it
                 would be a sixth item nobody but the admin can use. --}}
            @auth
                <x-ui.pill :href="route('dashboard')" variant="primary" class="lg:hidden" wire:navigate>
                    {{ __('Dashboard') }}
                </x-ui.pill>
            @endauth

            <x-ui.theme-toggle />
        </div>
    </x-ui.container>
</header>
