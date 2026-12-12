@props([
    'title' => null,
    'description' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.site-head', ['title' => $title, 'description' => $description])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-paper font-sans text-text antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-orange focus:px-5 focus:py-3 focus:font-semibold focus:text-on-orange">
            {{ __('Skip to content') }}
        </a>

        <main id="main">
            {{ $slot }}
        </main>

        <x-ui.footer />

        <x-ui.bottom-nav />
    </body>
</html>
