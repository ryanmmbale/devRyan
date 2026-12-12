<div>
    {{-- Hero --}}
    <x-ui.hero>
        <x-ui.eyebrow>{{ $site->get('profile.role') }} · {{ $site->get('profile.location') }}</x-ui.eyebrow>

        <x-ui.heading :level="1" size="hero" class="max-w-[1060px]">
            {{ $site->get('hero.headline') }} <x-ui.script>{{ $site->get('hero.accent') }}</x-ui.script>
        </x-ui.heading>

        <p class="max-w-[620px] text-[1.1875rem] leading-relaxed">{{ $site->get('hero.intro') }}</p>

        <div class="flex flex-wrap gap-3">
            <x-ui.button href="#work">{{ __('See my work') }}</x-ui.button>
            <x-ui.button href="#writing" variant="outline">{{ __('Read the blog') }}</x-ui.button>
        </div>

        <x-slot:tools>
            @foreach ($site->get('tools', []) as $tool)
                <span>{{ $tool }}</span>
            @endforeach
        </x-slot:tools>
    </x-ui.hero>

    {{-- Selected work --}}
    <x-ui.section id="work" tone="crimson">
        <x-ui.section-head>
            <x-ui.heading :level="2">{{ __('Selected') }} <x-ui.script>{{ __('work') }}</x-ui.script></x-ui.heading>

            <x-slot:aside>
                <p class="text-base leading-normal text-muted">{{ __('Platforms I’ve designed and built end to end.') }}</p>
            </x-slot:aside>
        </x-ui.section-head>

        <ol class="m-0 list-none border-t border-line p-0">
            @foreach ($projects as $index => $project)
                <x-ui.work-item
                    :index="$index + 1"
                    :name="$project->name"
                    :summary="$project->summary"
                    :stack="$project->stack"
                    :href="$project->url"
                />
            @endforeach
        </ol>

        <div class="mt-10">
            <x-ui.pill :href="route('projects')" size="md" wire:navigate>{{ __('All work') }} &rarr;</x-ui.pill>
        </div>
    </x-ui.section>

    {{-- Writing --}}
    <x-ui.section id="writing">
        <x-ui.section-head>
            <x-ui.heading :level="2">{{ __('Writing') }}</x-ui.heading>

            <x-slot:aside>
                <a href="{{ route('writing') }}" wire:navigate class="font-semibold text-ink underline-offset-4 hover:underline">
                    {{ __('All posts') }} &rarr;
                </a>
            </x-slot:aside>
        </x-ui.section-head>

        @if ($posts->isNotEmpty())
            <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))]">
                @foreach ($posts as $post)
                    <x-ui.post-card
                        :title="$post->title"
                        :summary="$post->summary()"
                        :date="$post->published_at?->format('j M Y')"
                        :reading-time="trans_choice('{1}:count min read|[2,*]:count min read', $post->reading_minutes, ['count' => $post->reading_minutes])"
                        :href="route('post', $post)"
                        wire:navigate
                    />
                @endforeach
            </div>
        @else
            <p class="text-[1.0625rem] leading-relaxed text-muted">{{ __('First post coming soon.') }}</p>
        @endif
    </x-ui.section>

    {{-- About --}}
    <x-ui.section id="about" tone="crimson">
        @if ($photo)
            <img
                src="{{ $photo }}"
                alt="{{ $site->get('profile.name') }}"
                class="mb-8 size-32 rounded-full border-2 border-line object-cover sm:size-40"
            >
        @endif

        <div class="mb-10 flex flex-wrap items-end justify-between gap-5">
            <x-ui.heading :level="2">{{ __('About') }} <x-ui.script>{{ __('me') }}</x-ui.script></x-ui.heading>

            @if ($cvUrl)
                {{-- Drive decides who can open it; anyone else gets its own
                     request-access screen, which is the intent. --}}
                <x-ui.button :href="$cvUrl" variant="outline" target="_blank" rel="noopener">
                    {{ __('View CV') }}
                </x-ui.button>
            @endif
        </div>

        <div class="flex flex-wrap gap-4">
            <x-ui.tile class="flex flex-[2_1_520px] flex-col gap-4">
                @foreach ($site->get('about.paragraphs', []) as $paragraph)
                    <p class="text-[1.1875rem] leading-[1.65]">{{ $paragraph }}</p>
                @endforeach
            </x-ui.tile>

            <x-ui.tile tone="orange" class="flex flex-[1_1_280px] flex-col justify-between gap-4">
                <x-ui.eyebrow>{{ __('Now building') }}</x-ui.eyebrow>
                <x-ui.heading :level="3" size="tile">{{ $site->get('profile.now_building') }}</x-ui.heading>
            </x-ui.tile>

            <x-ui.tile class="flex flex-[1_1_260px] flex-col gap-4">
                <x-ui.eyebrow>{{ __('Stack') }}</x-ui.eyebrow>

                <div class="flex flex-wrap gap-2">
                    @foreach ($site->get('stack', []) as $item)
                        <x-ui.chip>{{ $item }}</x-ui.chip>
                    @endforeach
                </div>
            </x-ui.tile>

            <x-ui.tile tone="paper" class="flex flex-[1_1_260px] flex-col justify-between gap-3">
                <x-ui.eyebrow>{{ __('Based in') }}</x-ui.eyebrow>
                <x-ui.heading :level="3" size="tile-lg">{{ $site->get('profile.location') }}</x-ui.heading>
                <p class="font-label text-sm tabular-nums text-muted">{{ $site->get('profile.timezone') }}</p>
            </x-ui.tile>

            <x-ui.tile class="flex flex-[1_1_260px] flex-col justify-between gap-3">
                <x-ui.eyebrow>{{ __('Open to') }}</x-ui.eyebrow>
                <p class="text-xl font-semibold leading-snug text-ink">{{ $site->get('profile.open_to') }}</p>
            </x-ui.tile>
        </div>
    </x-ui.section>

    {{-- Contact --}}
    <x-ui.section id="contact">
        <div class="flex flex-col gap-7">
            <x-ui.heading :level="2" size="display">
                {{ $site->get('contact.headline') }} <x-ui.script>{{ $site->get('contact.accent') }}</x-ui.script>
            </x-ui.heading>

            <a
                href="mailto:{{ $site->get('profile.email') }}"
                class="self-start text-[clamp(1.375rem,2.6vw,2rem)] font-semibold text-ink underline decoration-orange decoration-4 underline-offset-8"
            >{{ $site->get('profile.email') }}</a>

            <div class="flex flex-wrap gap-2.5">
                @foreach ($site->get('socials', []) as $social)
                    <x-ui.pill :href="$social['url']" size="md">{{ $social['label'] }}</x-ui.pill>
                @endforeach
            </div>
        </div>
    </x-ui.section>
</div>
