<section class="w-full">
    <x-ui.page-header :eyebrow="$post ? __('Editing') : __('New post')" size="item">
        {{ $post?->title ?: __('Untitled') }}

        <x-slot:actions>
            @if ($post)
                <x-ui.pill :href="route('post', $post)" target="_blank">{{ __('View') }}</x-ui.pill>
            @endif

            <x-ui.pill :href="route('admin.posts')" wire:navigate>{{ __('Back') }}</x-ui.pill>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="save" class="flex flex-wrap items-start gap-4">
        <x-ui.tile class="flex flex-[2_1_560px] flex-col gap-6">
            <flux:input wire:model="title" :label="__('Title')" required autofocus />

            <flux:textarea
                wire:model="excerpt"
                :label="__('Excerpt')"
                :description="__('One line for the card on the writing page. Left blank, the opening of the post is used.')"
                rows="2"
            />

            <flux:field>
                <flux:label>{{ __('Post') }}</flux:label>

                <flux:editor wire:model="body" toolbar="heading | bold italic strike | bullet ordered blockquote | link code | undo redo" />

                <flux:error name="body" />
            </flux:field>
        </x-ui.tile>

        <x-ui.tile class="flex flex-[1_1_280px] flex-col gap-6">
            <x-ui.eyebrow>{{ __('Publishing') }}</x-ui.eyebrow>

            <flux:switch
                wire:model="published"
                :label="__('Published')"
                :description="__('Off keeps it a draft, visible only to you.')"
            />

            <flux:separator variant="subtle" />

            <flux:input
                wire:model="slug"
                :label="__('URL')"
                :description="__('Left blank, this comes from the title.')"
                :placeholder="__('from-the-title')"
            />

            @if ($post)
                <div class="flex flex-col gap-1">
                    <x-ui.eyebrow>{{ __('Reading time') }}</x-ui.eyebrow>
                    <p class="font-label text-sm text-muted">{{ $post->reading_minutes }} min &middot; {{ __('counted on save') }}</p>
                </div>
            @endif

            <flux:separator variant="subtle" />

            <div class="flex flex-wrap gap-2">
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
                <flux:button variant="ghost" wire:click="saveAndClose">{{ __('Save and close') }}</flux:button>
            </div>
        </x-ui.tile>
    </form>
</section>
