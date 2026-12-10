@props([
    'size' => 'sm',
])

@php
    $items = app(App\Actions\FindUnwrittenContent::class)();
@endphp

{{--
    Copy that is still a placeholder. These strings render live on the public
    site, so the count is "visible to visitors right now", not "saved but
    unpublished". There is no content editor yet, so the panel names the config
    key to edit rather than linking anywhere.
--}}
<div
    x-data="{ open: false }"
    x-on:keydown.escape.prevent.stop="open = false; $refs.trigger?.focus()"
    x-on:click.outside="open = false"
    {{ $attributes->class(['relative']) }}
>
    <x-ui.icon-button
        :size="$size"
        :label="__('Unwritten copy')"
        x-ref="trigger"
        x-on:click="open = ! open"
        x-bind:aria-expanded="open ? 'true' : 'false'"
        aria-haspopup="dialog"
    >
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 6h16M4 12h10M4 18h7" />
        </svg>

        @if ($items->isNotEmpty())
            <span class="absolute -end-1 -top-1 inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-orange px-1 font-mono text-[0.6875rem] font-medium leading-5 text-on-orange">
                {{ $items->count() }}
            </span>
        @endif
    </x-ui.icon-button>

    <div
        x-cloak
        x-show="open"
        x-transition.origin.top.right
        role="dialog"
        aria-label="{{ __('Unwritten copy') }}"
        class="absolute end-0 top-full z-20 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-2xl border border-line bg-surface p-4 shadow-lg shadow-black/10"
    >
        <x-ui.eyebrow>{{ __('Unwritten') }} &middot; {{ $items->count() }}</x-ui.eyebrow>

        @if ($items->isEmpty())
            <p class="mt-3 text-sm leading-relaxed text-muted">{{ __('Nothing left — every placeholder has been written.') }}</p>
        @else
            <p class="mt-2 text-sm leading-relaxed text-muted">
                {{ __('Showing live on the site. Edit in config/portfolio.php.') }}
            </p>

            <ul class="mt-3 max-h-72 list-none space-y-2 overflow-y-auto p-0">
                @foreach ($items as $item)
                    <li class="flex flex-col gap-0.5 border-b border-line pb-2 last:border-0">
                        <span class="font-mono text-[0.6875rem] uppercase tracking-eyebrow text-muted">{{ $item['label'] }}</span>
                        <span class="truncate text-sm text-ink">{{ $item['value'] }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
