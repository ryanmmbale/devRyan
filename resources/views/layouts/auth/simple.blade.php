<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="ctx-paper min-h-screen bg-crimson font-sans text-text antialiased">
        <div class="relative flex min-h-svh items-center justify-center overflow-hidden p-4 py-12">
            <x-auth.scenery variant="page" />

            <main class="relative w-full max-w-[440px] overflow-hidden rounded-[24px] bg-surface shadow-[0_30px_80px_rgba(20,4,5,0.45)]">
                <div class="relative h-[240px]">
                    <x-auth.scenery variant="card" />
                </div>

                <div class="flex flex-col gap-[18px] px-9 pb-7 pt-8">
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
