<div>
    <x-ui.masthead>
        <x-ui.eyebrow>
            {{ $post->published_at?->format('j M Y') ?? __('Draft') }} &middot;
            {{ trans_choice('{1}:count min read|[2,*]:count min read', $post->reading_minutes, ['count' => $post->reading_minutes]) }}
        </x-ui.eyebrow>

        <x-ui.heading :level="1" size="section" class="max-w-[900px]">{{ $post->title }}</x-ui.heading>

        @if (filled($post->excerpt))
            <p class="max-w-[640px] text-[1.1875rem] leading-relaxed text-muted">{{ $post->excerpt }}</p>
        @endif

        @unless ($post->isPublished())
            <p class="font-label text-eyebrow uppercase tracking-eyebrow text-orange">{{ __('Draft — only you can see this') }}</p>
        @endunless
    </x-ui.masthead>

    <x-ui.section>
        {{-- Rich text from the editor; the prose rules live in app.css. --}}
        <article class="prose-site max-w-[720px]">
            {!! $post->body !!}
        </article>

        <div class="mt-14 border-t border-line pt-8">
            <x-ui.pill :href="route('writing')" wire:navigate>&larr; {{ __('All posts') }}</x-ui.pill>
        </div>
    </x-ui.section>
</div>
