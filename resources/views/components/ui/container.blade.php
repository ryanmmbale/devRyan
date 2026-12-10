{{-- Content well: 1200px max with the handoff's 32px side padding. --}}
<div {{ $attributes->class(['mx-auto w-full max-w-[1200px] px-5 sm:px-8']) }}>
    {{ $slot }}
</div>
