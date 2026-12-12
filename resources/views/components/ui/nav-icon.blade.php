@props([
    'name',
])

<svg {{ $attributes->class(['shrink-0 transition-all duration-300 ease-out motion-reduce:transition-none']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('home')
            <path d="M3 10.5 12 3l9 7.5" />
            <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5" />
            @break

        @case('work')
            <rect x="3" y="7" width="18" height="13" rx="2" />
            <path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
            @break

        @case('writing')
            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H6.5A2.5 2.5 0 0 1 4 18.5Z" />
            <path d="M8 7.5h7M8 11h7" />
            @break

        @case('about')
            <circle cx="12" cy="8.5" r="3.5" />
            <path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" />
            @break

        @case('contact')
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3 7.5 9 6 9-6" />
            @break
    @endswitch
</svg>
