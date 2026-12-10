@props([
    'sidebar' => false,
])

{{-- Flux swaps the two marks on appearance, so the admin follows the site theme. --}}
@if($sidebar)
    <flux:sidebar.brand
        :logo="asset('images/logo-light.png')"
        logo:dark="{{ asset('images/logo-dark.png') }}"
        :alt="config('app.name', 'Laravel')"
        {{ $attributes }}
    />
@else
    <flux:brand
        :logo="asset('images/logo-light.png')"
        logo:dark="{{ asset('images/logo-dark.png') }}"
        :alt="config('app.name', 'Laravel')"
        {{ $attributes }}
    />
@endif
