<div>
    <x-ui.masthead>
        <x-ui.eyebrow>{{ __('Notes and build logs') }}</x-ui.eyebrow>

        <x-ui.heading :level="1" size="section" class="max-w-[900px]">
            {{ __('Things I learned') }} <x-ui.script>{{ __('the long way.') }}</x-ui.script>
        </x-ui.heading>
    </x-ui.masthead>

    <x-ui.section>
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
            <p class="text-[1.1875rem] leading-relaxed text-muted">{{ __('Nothing published yet. Check back soon.') }}</p>
        @endif
    </x-ui.section>

    <x-ui.section tone="crimson">
        <div class="flex flex-col items-start gap-6">
            <x-ui.heading :level="2">{{ __('Have a project') }} <x-ui.script>{{ __('in mind?') }}</x-ui.script></x-ui.heading>
            <x-ui.button :href="rtrim(route('home'), '/').'/#contact'">{{ __('Get in touch') }}</x-ui.button>
        </div>
    </x-ui.section>
</div>
