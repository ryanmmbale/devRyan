<div>
    {{-- Hero --}}
    <x-site.hero>
        <x-site.eyebrow>{{ $profile['role'] }} · {{ $profile['location'] }}</x-site.eyebrow>

        <x-site.heading :level="1" size="hero" class="max-w-[1060px]">
            {{ $headlines['hero'][0] }} <x-site.script>{{ $headlines['hero'][1] }}</x-site.script>
        </x-site.heading>

        <p class="max-w-[620px] text-[1.1875rem] leading-relaxed">{{ $intro }}</p>

        <div class="flex flex-wrap gap-3">
            <x-site.button href="#work">{{ __('See my work') }}</x-site.button>
            <x-site.button href="#writing" variant="outline">{{ __('Read the blog') }}</x-site.button>
        </div>

        <x-slot:tools>
            @foreach ($tools as $tool)
                <span>{{ $tool }}</span>
            @endforeach
        </x-slot:tools>
    </x-site.hero>

    {{-- Selected work --}}
    <x-site.section id="work" tone="crimson">
        <x-site.section-head>
            <x-site.heading :level="2">{{ __('Selected') }} <x-site.script>{{ __('work') }}</x-site.script></x-site.heading>

            <x-slot:aside>
                <p class="text-base leading-normal text-muted">{{ __('Platforms I’ve designed and built end to end.') }}</p>
            </x-slot:aside>
        </x-site.section-head>

        <ol class="m-0 list-none border-t border-line p-0">
            @foreach ($projects as $index => $project)
                <x-site.work-item
                    :index="$index + 1"
                    :name="$project['name']"
                    :summary="$project['summary']"
                    :stack="$project['stack']"
                    :href="$project['url']"
                />
            @endforeach
        </ol>

        <div class="mt-10">
            <x-site.pill :href="route('projects')" size="md" wire:navigate>{{ __('All work') }} &rarr;</x-site.pill>
        </div>
    </x-site.section>

    {{-- Writing --}}
    <x-site.section id="writing">
        <x-site.section-head>
            <x-site.heading :level="2">{{ __('Writing') }}</x-site.heading>

            <x-slot:aside>
                <a href="{{ route('writing') }}" wire:navigate class="font-semibold text-ink underline-offset-4 hover:underline">
                    {{ __('All posts') }} &rarr;
                </a>
            </x-slot:aside>
        </x-site.section-head>

        <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))]">
            @foreach ($posts as $post)
                <x-site.post-card
                    :title="$post['title']"
                    :summary="$post['summary']"
                    :date="$post['date']"
                    :reading-time="$post['reading_time']"
                    :href="$post['url']"
                />
            @endforeach
        </div>
    </x-site.section>

    {{-- About --}}
    <x-site.section id="about" tone="crimson">
        <x-site.heading :level="2" class="mb-10">{{ __('About') }} <x-site.script>{{ __('me') }}</x-site.script></x-site.heading>

        <div class="flex flex-wrap gap-4">
            <x-site.tile class="flex flex-[2_1_520px] flex-col gap-4">
                @foreach ($about as $paragraph)
                    <p class="text-[1.1875rem] leading-[1.65]">{{ $paragraph }}</p>
                @endforeach
            </x-site.tile>

            <x-site.tile tone="orange" class="flex flex-[1_1_280px] flex-col justify-between gap-4">
                <x-site.eyebrow>{{ __('Now building') }}</x-site.eyebrow>
                <x-site.heading :level="3" size="tile">{{ $profile['now_building'] }}</x-site.heading>
            </x-site.tile>

            <x-site.tile class="flex flex-[1_1_260px] flex-col gap-4">
                <x-site.eyebrow>{{ __('Stack') }}</x-site.eyebrow>

                <div class="flex flex-wrap gap-2">
                    @foreach ($stack as $item)
                        <x-site.chip>{{ $item }}</x-site.chip>
                    @endforeach
                </div>
            </x-site.tile>

            <x-site.tile tone="paper" class="flex flex-[1_1_260px] flex-col justify-between gap-3">
                <x-site.eyebrow>{{ __('Based in') }}</x-site.eyebrow>
                <x-site.heading :level="3" size="tile-lg">{{ $profile['location'] }}</x-site.heading>
                <p class="font-mono text-sm text-muted">{{ $profile['timezone'] }}</p>
            </x-site.tile>

            <x-site.tile class="flex flex-[1_1_260px] flex-col justify-between gap-3">
                <x-site.eyebrow>{{ __('Open to') }}</x-site.eyebrow>
                <p class="text-xl font-semibold leading-snug text-ink">{{ $profile['open_to'] }}</p>
            </x-site.tile>
        </div>
    </x-site.section>

    {{-- Contact --}}
    <x-site.section id="contact">
        <div class="flex flex-col gap-7">
            <x-site.heading :level="2" size="display">
                {{ $headlines['contact'][0] }} <x-site.script>{{ $headlines['contact'][1] }}</x-site.script>
            </x-site.heading>

            <a
                href="mailto:{{ $profile['email'] }}"
                class="self-start text-[clamp(1.375rem,2.6vw,2rem)] font-semibold text-ink underline decoration-orange decoration-4 underline-offset-8"
            >{{ $profile['email'] }}</a>

            <div class="flex flex-wrap gap-2.5">
                @foreach ($socials as $social)
                    <x-site.pill :href="$social['url']" size="md">{{ $social['label'] }}</x-site.pill>
                @endforeach
            </div>
        </div>
    </x-site.section>
</div>
