@php
    $profile = config('portfolio.profile');
    $socials = config('portfolio.socials');

    $home = rtrim(route('home'), '/').'/';

    $footerLinkClasses = 'font-display text-[1.75rem] uppercase tracking-[0.01em] text-ink no-underline hover:underline';
@endphp

<footer {{ $attributes->class(['ctx-crimson bg-paper text-text']) }}>
    <x-site.container class="flex flex-col gap-4 pb-8 pt-12">
        <div class="flex flex-wrap gap-4">
            <x-site.tile class="flex flex-[2_1_480px] flex-col justify-between gap-6">
                <x-site.logo variant="on-dark" :height="48" class="self-start" />
                <p class="text-base leading-relaxed text-on-crimson-soft">{{ $profile['tagline'] }}</p>
            </x-site.tile>

            <x-site.tile as="nav" tone="paper" aria-label="{{ __('Footer') }}" class="flex flex-[1_1_260px] flex-col gap-3.5">
                <x-site.eyebrow>{{ __('Pages') }}</x-site.eyebrow>

                <a href="{{ route('projects') }}" wire:navigate class="{{ $footerLinkClasses }}">{{ __('Work') }}</a>
                <a href="{{ route('writing') }}" wire:navigate class="{{ $footerLinkClasses }}">{{ __('Writing') }}</a>
                <a href="{{ $home }}#about" class="{{ $footerLinkClasses }}">{{ __('About') }}</a>
            </x-site.tile>

            <x-site.tile tone="orange" class="flex flex-[1_1_260px] flex-col justify-between gap-4">
                <x-site.eyebrow>{{ __('Elsewhere') }}</x-site.eyebrow>

                <div class="flex flex-wrap gap-2">
                    @foreach ($socials as $social)
                        <x-site.pill :href="$social['url']">{{ $social['label'] }}</x-site.pill>
                    @endforeach
                </div>
            </x-site.tile>
        </div>

        <div class="flex flex-wrap gap-4">
            <p class="flex flex-[3_1_480px] flex-wrap items-center justify-between gap-2 rounded-full border border-line px-8 py-5 font-mono text-eyebrow text-muted">
                <span>&copy; {{ now()->year }} {{ $profile['name'] }}</span>
                <span>{{ $profile['location'] }} · {{ $profile['timezone'] }}</span>
            </p>

            <a href="#top" class="inline-flex min-h-[60px] flex-[1_1_200px] items-center justify-center rounded-full bg-on-crimson px-5 font-semibold text-crimson no-underline">
                {{ __('Back to top') }} &uarr;
            </a>
        </div>
    </x-site.container>
</footer>
