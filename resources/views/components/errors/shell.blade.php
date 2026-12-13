@props([
    'code',
    'eyebrow',
    'headline',
    'accent' => null,
    'mood' => 'shrug',
    'illustrationLabel' => null,
    'back' => true,
])

{{--
    Deliberately standalone: no Livewire, no site layout, and above all no
    database. The site head and footer both read settings, so a 500 or 503
    rendered through them would fail a second time while trying to explain the
    first failure. Everything here comes from config, routes and files.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex" />

        <title>{{ $code }} &middot; {{ config('app.name', 'Laravel') }}</title>

        <meta name="theme-color" content="#F6F1E9" media="(prefers-color-scheme: light)">
        <meta name="theme-color" content="#140A0B" media="(prefers-color-scheme: dark)">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon-32.png" type="image/png" sizes="32x32">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxAppearance
    </head>
    <body class="ctx-paper min-h-screen overflow-x-hidden bg-paper font-sans text-text antialiased">
        <div class="flex min-h-screen flex-col">
            <header>
                <x-ui.container class="flex flex-wrap items-center justify-between gap-4 py-6">
                    <a href="{{ route('home') }}" aria-label="{{ config('app.name') }}, {{ __('home') }}" class="inline-flex min-h-[44px] items-center">
                        <x-ui.logo :height="30" />
                    </a>

                    <x-ui.pill :href="route('home')">{{ __('Home') }}</x-ui.pill>
                </x-ui.container>
            </header>

            <main class="flex-1">
                <x-ui.container class="flex flex-wrap items-center justify-center gap-12 py-12 pb-24 lg:gap-24">
                    <x-errors.mascot :mood="$mood" :code="$code" :label="$illustrationLabel" />

                    <div class="flex max-w-[560px] flex-[1_1_420px] flex-col gap-6">
                        <x-ui.eyebrow>{{ $eyebrow }}</x-ui.eyebrow>

                        <x-ui.heading :level="1" size="display" class="tracking-[0.04em]">
                            {{ $headline }}@if ($accent) <x-ui.script>{{ $accent }}</x-ui.script>@endif
                        </x-ui.heading>

                        <p class="text-[1.1875rem] leading-relaxed">{{ $slot }}</p>

                        <div class="flex flex-wrap gap-3">
                            <x-ui.button :href="route('home')">{{ __('Home') }}</x-ui.button>

                            @if ($back)
                                <x-ui.button href="javascript:history.back()" variant="outline">{{ __('Back') }}</x-ui.button>
                            @endif
                        </div>

                        @isset($aside)
                            <div class="text-base leading-relaxed text-muted">{{ $aside }}</div>
                        @endisset
                    </div>
                </x-ui.container>
            </main>

            <footer class="border-t border-line">
                <x-ui.container class="flex flex-wrap justify-between gap-3 py-5 font-label text-eyebrow font-semibold tabular-nums text-muted">
                    <span>&copy; {{ now()->year }} {{ config('app.name') }}</span>
                    <span>{{ __('Error') }} {{ $code }}</span>
                </x-ui.container>
            </footer>
        </div>
    </body>
</html>
