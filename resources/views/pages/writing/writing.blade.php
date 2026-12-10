<div>
    <x-site.masthead>
        <x-site.eyebrow>{{ __('Notes and build logs') }}</x-site.eyebrow>

        <x-site.heading :level="1" size="section" class="max-w-[900px]">
            {{ __('Things I learned') }} <x-site.script>{{ __('the long way.') }}</x-site.script>
        </x-site.heading>
    </x-site.masthead>

    <x-site.section>
        @if (filled($posts))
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
        @else
            <p class="text-[1.1875rem] leading-relaxed text-muted">{{ __('Nothing published yet. Check back soon.') }}</p>
        @endif
    </x-site.section>

    <x-site.section tone="crimson">
        <div class="flex flex-col items-start gap-6">
            <x-site.heading :level="2">{{ __('Have a project') }} <x-site.script>{{ __('in mind?') }}</x-site.script></x-site.heading>
            <x-site.button :href="rtrim(route('home'), '/').'/#contact'">{{ __('Get in touch') }}</x-site.button>
        </div>
    </x-site.section>
</div>
