@php
    $home = rtrim(route('home'), '/').'/';

    $items = [
        ['label' => __('Home'), 'href' => route('home'), 'icon' => 'home', 'current' => request()->routeIs('home')],
        ['label' => __('Work'), 'href' => route('projects'), 'icon' => 'work', 'current' => request()->routeIs('projects')],
        ['label' => __('Writing'), 'href' => route('writing'), 'icon' => 'writing', 'current' => request()->routeIs('writing', 'post')],
        ['label' => __('About'), 'href' => $home.'#about', 'icon' => 'about', 'current' => false],
        ['label' => __('Contact'), 'href' => $home.'#contact', 'icon' => 'contact', 'current' => false],
    ];
@endphp

{{--
    Phone and tablet navigation. Sits above the content rather than in the
    header, because a thumb reaches the bottom of a screen and not the top.
    Shrinks on scroll down and returns on scroll up — the scroll handler lives
    in resources/js/site.js, registered as Alpine.data('bottomNav').
--}}
<nav
    x-data="bottomNav"
    aria-label="{{ __('Primary') }}"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-40 flex justify-center px-4 pb-[max(1rem,env(safe-area-inset-bottom))] lg:hidden"
>
    <div
        x-bind:class="compact ? 'py-1.5 px-2' : 'py-2.5 px-3'"
        class="pointer-events-auto flex max-w-full items-end gap-0.5 overflow-hidden rounded-full border border-line bg-surface/80 shadow-lg shadow-black/10 backdrop-blur-xl transition-all duration-300 ease-out motion-reduce:transition-none"
    >
        @foreach ($items as $item)
            <a
                href="{{ $item['href'] }}"
                @if ($item['current']) aria-current="page" @endif
                @class([
                    'flex flex-col items-center justify-center gap-1 rounded-full px-3 transition-all duration-300 ease-out motion-reduce:transition-none',
                    'text-ink' => $item['current'],
                    'text-muted' => ! $item['current'],
                ])
                x-bind:class="compact ? 'py-1.5' : 'py-1'"
            >
                <x-ui.nav-icon :name="$item['icon']" x-bind:class="compact ? 'size-5' : 'size-[22px]'" />

                <span
                    x-bind:class="compact ? 'max-h-0 opacity-0' : 'max-h-4 opacity-100'"
                    class="overflow-hidden text-[0.6875rem] font-semibold leading-4 transition-all duration-300 ease-out motion-reduce:transition-none"
                >{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>

{{-- Keeps the last of the page clear of the bar. --}}
<div aria-hidden="true" class="h-24 lg:hidden"></div>
