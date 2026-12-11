@php
    $profile = config('portfolio.profile');
    $projects = App\Models\Project::query()->published()->count();
    $posts = App\Models\Post::query()->count();
    $drafts = App\Models\Post::query()->whereNull('published_at')->count();
@endphp

<x-layouts::app :title="__('Dashboard')">
    <x-ui.page-header :eyebrow="__('Dashboard')" size="item">
        {{ __('Welcome back,') }} <x-ui.script>{{ str($profile['name'])->before(' ') }}</x-ui.script>

        <x-slot:actions>
            <x-ui.pill :href="route('home')" size="md">{{ __('View site') }} &rarr;</x-ui.pill>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.bento>
        <x-ui.stat :label="__('Projects')" :value="$projects" :meta="__('on the work page')" />

        <x-ui.stat
            :label="__('Posts')"
            :value="$posts"
            :meta="$drafts > 0 ? __(':count in draft', ['count' => $drafts]) : __('all published')"
        />

        <x-ui.stat
            tone="orange"
            :label="__('Now building')"
            :value="$profile['now_building']"
            basis="flex-[2_1_320px]"
        />

        <x-ui.stat
            tone="paper"
            :label="__('Based in')"
            :value="$profile['location']"
            :meta="$profile['timezone']"
        />
    </x-ui.bento>

    <x-ui.bento class="mt-4">
        <x-ui.tile class="flex flex-[2_1_480px] flex-col gap-5">
            <x-ui.eyebrow>{{ __('Content') }}</x-ui.eyebrow>

            <p class="text-[1.0625rem] leading-relaxed">
                {{ __('Copy for the public site lives in config/portfolio.php. Anything still wrapped in square brackets is a placeholder waiting to be written.') }}
            </p>

            <div class="flex flex-wrap gap-2">
                @foreach (config('portfolio.stack') as $item)
                    <x-ui.chip>{{ $item }}</x-ui.chip>
                @endforeach
            </div>
        </x-ui.tile>

        <x-ui.tile class="flex flex-[1_1_260px] flex-col justify-between gap-4">
            <x-ui.eyebrow>{{ __('Shortcuts') }}</x-ui.eyebrow>

            <div class="flex flex-col items-start gap-2.5">
                <x-ui.pill :href="route('projects')">{{ __('Work') }}</x-ui.pill>
                <x-ui.pill :href="route('writing')">{{ __('Writing') }}</x-ui.pill>
                <x-ui.pill :href="route('profile.edit')" wire:navigate>{{ __('Settings') }}</x-ui.pill>
            </div>
        </x-ui.tile>
    </x-ui.bento>
</x-layouts::app>
