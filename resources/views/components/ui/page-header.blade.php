@props([
    'eyebrow' => null,
    'level' => 1,
    'size' => 'section',
])

{{--
    The editorial header: mono label over an Anton headline, with optional
    supporting copy and actions. Used for admin pages and sub-page mastheads
    alike — the heading inherits whatever surface it sits on.
--}}
<div {{ $attributes->class(['mb-8 flex flex-wrap items-end justify-between gap-4']) }}>
    <div class="flex flex-col gap-3">
        @if ($eyebrow)
            <x-ui.eyebrow>{{ $eyebrow }}</x-ui.eyebrow>
        @endif

        <x-ui.heading :level="$level" :size="$size">{{ $slot }}</x-ui.heading>

        @isset($description)
            <p class="max-w-[640px] text-base leading-relaxed text-muted">{{ $description }}</p>
        @endisset
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-3">
            {{ $actions }}
        </div>
    @endisset
</div>
