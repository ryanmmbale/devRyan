<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <flux:navlist aria-label="{{ __('Settings') }}">
            <flux:navlist.item :href="route('profile.edit')" wire:navigate>{{ __('Profile') }}</flux:navlist.item>
            <flux:navlist.item :href="route('security.edit')" wire:navigate>{{ __('Security') }}</flux:navlist.item>
            <flux:navlist.item :href="route('appearance.edit')" wire:navigate>{{ __('Appearance') }}</flux:navlist.item>
        </flux:navlist>
    </div>

    <flux:separator class="md:hidden" />

    {{-- Flux keeps the controls; the surface and headings are ours. --}}
    <x-ui.tile class="flex-1 self-stretch max-md:mt-6">
        <x-ui.heading :level="2" size="card">{{ $heading ?? '' }}</x-ui.heading>

        @if (filled($subheading ?? null))
            <p class="mt-2 text-base leading-relaxed text-muted">{{ $subheading }}</p>
        @endif

        <div class="mt-6 w-full max-w-lg">
            {{ $slot }}
        </div>
    </x-ui.tile>
</div>
