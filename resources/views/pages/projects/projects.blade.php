<div>
    <x-site.masthead>
        <x-site.eyebrow>{{ __('Selected work') }}</x-site.eyebrow>

        <x-site.heading :level="1" size="section" class="max-w-[900px]">
            {{ __('Platforms designed and built') }} <x-site.script>{{ __('end to end.') }}</x-site.script>
        </x-site.heading>

        <div class="flex flex-wrap gap-2">
            @foreach ($stack as $item)
                <x-site.chip>{{ $item }}</x-site.chip>
            @endforeach
        </div>
    </x-site.masthead>

    <x-site.section tone="crimson">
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
    </x-site.section>

    <x-site.section>
        <div class="flex flex-col items-start gap-6">
            <x-site.heading :level="2">{{ __('Want something') }} <x-site.script>{{ __('like this?') }}</x-site.script></x-site.heading>
            <x-site.button :href="rtrim(route('home'), '/').'/#contact'">{{ __('Get in touch') }}</x-site.button>
        </div>
    </x-site.section>
</div>
