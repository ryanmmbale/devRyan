<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="ctx-paper min-h-screen bg-crimson font-sans text-text antialiased">
        <div class="relative flex min-h-svh items-center justify-center overflow-hidden p-4 py-12">
            <x-auth.scenery variant="page" />

            {{-- The mockup stacks the scenery above the form, which is right on a
                 phone. Past lg that tall card floats as a chip in a lot of
                 background, so the two halves sit side by side instead and the
                 card becomes a landscape rectangle. --}}
            <main class="relative w-full max-w-[440px] overflow-hidden rounded-[24px] bg-surface shadow-[0_30px_80px_rgba(20,4,5,0.45)] lg:flex lg:max-w-[940px] lg:items-stretch lg:rounded-[28px]">
                <div class="relative h-[240px] lg:h-auto lg:w-[42%] lg:shrink-0">
                    <x-auth.scenery variant="card" />
                </div>

                <div class="flex flex-col gap-[18px] px-9 pb-7 pt-8 lg:min-h-[540px] lg:flex-1 lg:justify-center lg:gap-5 lg:px-14 lg:py-12">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
