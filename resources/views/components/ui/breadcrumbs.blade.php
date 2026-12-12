@php
    /**
     * Trail per admin route. Kept here rather than threaded through every page,
     * since the admin is small and the shape is purely positional.
     *
     * @var array<string, list<array{label: string, route?: string}>>
     */
    $trails = [
        'dashboard' => [
            ['label' => __('Dashboard')],
        ],
        'profile.edit' => [
            ['label' => __('Settings'), 'route' => 'profile.edit'],
            ['label' => __('Profile')],
        ],
        'security.edit' => [
            ['label' => __('Settings'), 'route' => 'profile.edit'],
            ['label' => __('Security')],
        ],
        'appearance.edit' => [
            ['label' => __('Settings'), 'route' => 'profile.edit'],
            ['label' => __('Appearance')],
        ],
    ];

    $trail = $trails[request()->route()?->getName()] ?? [];
@endphp

@if ($trail)
    <nav aria-label="{{ __('Breadcrumb') }}" {{ $attributes->class(['min-w-0']) }}>
        <ol class="flex items-center gap-2 font-label text-eyebrow uppercase tracking-eyebrow text-muted">
            @foreach ($trail as $crumb)
                @if (! $loop->first)
                    <li aria-hidden="true" class="text-muted/60">/</li>
                @endif

                <li class="min-w-0 truncate">
                    @if ($loop->last)
                        <span class="text-ink" aria-current="page">{{ $crumb['label'] }}</span>
                    @else
                        <a href="{{ route($crumb['route']) }}" wire:navigate class="no-underline hover:text-ink hover:underline">{{ $crumb['label'] }}</a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
