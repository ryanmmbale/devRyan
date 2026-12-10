{{--
    Writes through Flux's appearance store, so the choice is shared with the
    admin and survives a reload. The icon state is pure CSS, which keeps it
    correct before Alpine boots.
--}}
<button
    type="button"
    x-data
    x-on:click="window.Flux?.applyAppearance(document.documentElement.classList.contains('dark') ? 'light' : 'dark')"
    {{ $attributes->class(['inline-flex size-11 shrink-0 items-center justify-center rounded-full border-2 border-ink text-ink transition-transform duration-150 ease-out hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none motion-reduce:hover:translate-y-0']) }}
>
    <span class="sr-only dark:hidden">{{ __('Switch to dark mode') }}</span>
    <span class="sr-only hidden dark:inline">{{ __('Switch to light mode') }}</span>

    <svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
    </svg>

    <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
    </svg>
</button>
