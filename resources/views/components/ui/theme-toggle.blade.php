@props([
    'size' => 'md',
])

@php
    $options = [
        ['value' => 'light', 'label' => __('Light')],
        ['value' => 'dark', 'label' => __('Dark')],
        ['value' => 'system', 'label' => __('System')],
    ];

    $trigger = $size === 'sm' ? 'size-9' : 'size-11';
    $triggerIcon = $size === 'sm' ? 'size-4' : 'size-5';
@endphp

{{--
    Writes through Flux's appearance store, so the choice is shared with the
    admin and survives a reload. `system` is the default — Flux falls back to
    it whenever nothing is stored.

    The trigger icon is driven by the `.dark` class in pure CSS, so it is
    already correct on first paint; which of the three options is *selected*
    is Alpine state, shown as a check inside the menu where there is nothing
    to flash.
--}}
<div
    x-data="{
        open: false,
        choice: 'system',
        init() {
            try {
                this.choice = window.localStorage.getItem('flux.appearance') || 'system';
            } catch {
                this.choice = 'system';
            }
        },
        select(value) {
            this.choice = value;
            window.Flux?.applyAppearance(value);
            this.close();
        },
        close() {
            this.open = false;
            this.$refs.trigger?.focus();
        },
    }"
    x-on:keydown.escape.prevent.stop="close()"
    x-on:click.outside="open = false"
    {{ $attributes->class(['relative']) }}
>
    <button
        type="button"
        x-ref="trigger"
        x-on:click="open = ! open"
        x-bind:aria-expanded="open ? 'true' : 'false'"
        aria-haspopup="menu"
        class="inline-flex {{ $trigger }} shrink-0 items-center justify-center rounded-full border-2 border-ink text-ink transition-transform duration-150 ease-out hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none motion-reduce:hover:translate-y-0"
    >
        <span class="sr-only">{{ __('Theme') }}</span>

        <x-ui.theme-icon name="moon" class="{{ $triggerIcon }} dark:hidden" />
        <x-ui.theme-icon name="sun" class="hidden {{ $triggerIcon }} dark:block" />
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition.origin.top.right
        role="menu"
        aria-label="{{ __('Theme') }}"
        class="absolute end-0 top-full z-20 mt-2 w-44 rounded-2xl border border-line bg-surface p-1.5 shadow-lg shadow-black/10"
    >
        @foreach ($options as $option)
            <button
                type="button"
                role="menuitemradio"
                x-bind:aria-checked="choice === '{{ $option['value'] }}' ? 'true' : 'false'"
                x-on:click="select('{{ $option['value'] }}')"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-[0.9375rem] font-medium text-ink hover:bg-paper focus-visible:bg-paper focus-visible:outline-none"
            >
                <x-ui.theme-icon :name="$option['value']" class="size-4 shrink-0" />

                <span class="flex-1">{{ $option['label'] }}</span>

                <svg
                    x-cloak
                    x-show="choice === '{{ $option['value'] }}'"
                    class="size-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            </button>
        @endforeach
    </div>
</div>
