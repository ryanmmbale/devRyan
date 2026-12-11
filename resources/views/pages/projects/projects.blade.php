<div>
    <x-ui.masthead>
        <x-ui.eyebrow>{{ __('Selected work') }}</x-ui.eyebrow>

        <x-ui.heading :level="1" size="section" class="max-w-[900px]">
            {{ __('Platforms designed and built') }} <x-ui.script>{{ __('end to end.') }}</x-ui.script>
        </x-ui.heading>

        <div class="flex flex-wrap gap-2">
            @foreach ($stack as $item)
                <x-ui.chip>{{ $item }}</x-ui.chip>
            @endforeach
        </div>
    </x-ui.masthead>

    <x-ui.section tone="crimson">
        @if ($projects->isNotEmpty())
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
        @else
            <p class="text-[1.1875rem] leading-relaxed text-muted">{{ __('Nothing here yet.') }}</p>
        @endif
    </x-ui.section>

    <x-ui.section>
        <div class="flex flex-col items-start gap-6">
            <x-ui.heading :level="2">{{ __('Want something') }} <x-ui.script>{{ __('like this?') }}</x-ui.script></x-ui.heading>
            <x-ui.button :href="rtrim(route('home'), '/').'/#contact'">{{ __('Get in touch') }}</x-ui.button>
        </div>
    </x-ui.section>
</div>
