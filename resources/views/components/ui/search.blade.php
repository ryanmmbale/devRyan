@props([
    'size' => 'sm',
])

@php
    $pages = [
        ['label' => __('Dashboard'), 'href' => route('dashboard'), 'icon' => 'layout-grid'],
        ['label' => __('Profile'), 'href' => route('profile.edit'), 'icon' => 'user'],
        ['label' => __('Security'), 'href' => route('security.edit'), 'icon' => 'lock-closed'],
        ['label' => __('Appearance'), 'href' => route('appearance.edit'), 'icon' => 'swatch'],
        ['label' => __('Home'), 'href' => route('home'), 'icon' => 'home'],
        ['label' => __('Work'), 'href' => route('projects'), 'icon' => 'folder-git-2'],
        ['label' => __('Writing'), 'href' => route('writing'), 'icon' => 'book-open-text'],
    ];

    // navigator.platform is deprecated but still the most reliable signal here.
    $shortcutHint = "(navigator.userAgentData?.platform ?? navigator.platform ?? '').toLowerCase().includes('mac') ? '⌘K' : 'Ctrl K'";
@endphp

{{-- Flux's command palette. The trigger binds the keyboard shortcut itself. --}}
<flux:modal.trigger name="site-search" shortcut="cmd.k">
    {{-- Expanded field, wide enough to show the shortcut. --}}
    <button
        type="button"
        class="hidden h-9 w-56 items-center gap-2.5 rounded-full border border-line bg-paper ps-3 pe-2 text-start text-muted transition-colors duration-150 hover:border-ink hover:text-ink sm:inline-flex lg:w-64"
    >
        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
        </svg>

        <span class="flex-1 text-sm">{{ __('Search') }}</span>

        <kbd
            x-data
            x-text="{{ $shortcutHint }}"
            class="shrink-0 rounded-full border border-line px-2 py-0.5 font-mono text-[0.6875rem] font-medium"
        >&#8984;K</kbd>
    </button>

    {{-- Below sm there is no room for the field, so it falls back to the icon. --}}
    <x-ui.icon-button :size="$size" :label="__('Search')" class="sm:hidden">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
        </svg>
    </x-ui.icon-button>
</flux:modal.trigger>

<flux:modal name="site-search" variant="bare" class="w-full max-w-xl">
    <flux:command>
        <flux:command.input :placeholder="__('Search pages and content…')" />

        <flux:command.items>
            @foreach ($pages as $page)
                <flux:command.item :href="$page['href']" :icon="$page['icon']">{{ $page['label'] }}</flux:command.item>
            @endforeach

            @foreach (App\Models\Project::query()->published()->get() as $project)
                <flux:command.item :href="route('admin.projects.edit', $project)" icon="folder-git-2">{{ $project->name }}</flux:command.item>
            @endforeach

            <flux:command.empty>{{ __('Nothing matches that.') }}</flux:command.empty>
        </flux:command.items>
    </flux:command>
</flux:modal>
