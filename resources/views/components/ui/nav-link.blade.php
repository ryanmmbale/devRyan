@props([
    'href',
    'current' => false,
])

<a
    href="{{ $href }}"
    @if ($current) aria-current="page" @endif
    {{ $attributes->class([
        'inline-flex min-h-[44px] items-center text-[0.9375rem] font-medium text-ink no-underline underline-offset-4 hover:underline',
        'underline' => $current,
    ]) }}
>{{ $slot }}</a>
