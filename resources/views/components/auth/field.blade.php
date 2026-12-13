@props([
    'name',
    'label',
    'type' => 'text',
    'icon' => null,
    'value' => null,
])

{{--
    The pill field from the sign-in design. Hand-rolled rather than a
    flux:input because the shape is specific — fully rounded, icon inside the
    well, border on the wrapper rather than the control — and because the admin
    stylesheet rounds Flux controls to a softer radius it should keep.
--}}
<div class="flex flex-col gap-1.5">
    <label for="{{ $name }}" class="text-sm font-semibold text-ink">{{ $label }}</label>

    <div @class([
        'flex min-h-[52px] items-center gap-2.5 rounded-full border-[1.5px] bg-paper px-[18px] text-muted',
        'border-line focus-within:border-orange' => ! $errors->has($name),
        'border-script' => $errors->has($name),
    ])>
        @if ($icon === 'mail')
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="M3 7l9 6 9-6" />
            </svg>
        @elseif ($icon === 'lock')
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0">
                <rect x="5" y="11" width="14" height="10" rx="2" />
                <path d="M8 11V8a4 4 0 0 1 8 0v3" />
            </svg>
        @endif

        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $value }}"
            @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->class(['min-w-0 flex-1 border-0 bg-transparent py-3.5 font-sans text-base text-text outline-none placeholder:text-muted/70']) }}
        >
    </div>

    @error($name)
        <p id="{{ $name }}-error" class="text-sm font-medium text-script">{{ $message }}</p>
    @enderror
</div>
