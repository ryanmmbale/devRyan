{{-- Section heading on the left, supporting copy or a link on the right. --}}
<div {{ $attributes->class(['mb-10 flex flex-wrap items-end justify-between gap-4']) }}>
    <div class="flex flex-col gap-3">
        {{ $slot }}
    </div>

    @isset($aside)
        <div class="max-w-[380px]">
            {{ $aside }}
        </div>
    @endisset
</div>
