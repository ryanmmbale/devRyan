<section class="w-full">
    <x-ui.page-header :eyebrow="__('Content')" size="item">
        {{ __('Writing') }}

        <x-slot:actions>
            <x-ui.pill :href="route('admin.posts.create')" variant="primary" size="md" wire:navigate>
                {{ __('New post') }}
            </x-ui.pill>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="mb-6 flex flex-wrap items-center gap-3">
        <flux:input
            wire:model.live.debounce.300ms="search"
            icon="magnifying-glass"
            :placeholder="__('Search posts…')"
            class="max-w-xs"
        />

        <flux:select wire:model.live="status" class="max-w-40">
            <flux:select.option value="all">{{ __('All') }}</flux:select.option>
            <flux:select.option value="published">{{ __('Published') }}</flux:select.option>
            <flux:select.option value="draft">{{ __('Drafts') }}</flux:select.option>
        </flux:select>
    </div>

    @if ($this->posts->isNotEmpty())
        <x-ui.tile class="p-0! sm:p-0!">
            <flux:table :paginate="$this->posts">
                <flux:table.columns>
                    <flux:table.column>{{ __('Title') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column>{{ __('Published') }}</flux:table.column>
                    <flux:table.column>{{ __('Read') }}</flux:table.column>
                    <flux:table.column />
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($this->posts as $post)
                        <flux:table.row :key="$post->id">
                            <flux:table.cell>
                                <a href="{{ route('admin.posts.edit', $post) }}" wire:navigate class="font-medium text-ink hover:underline">
                                    {{ $post->title }}
                                </a>
                            </flux:table.cell>

                            <flux:table.cell>
                                <flux:badge size="sm" :color="$post->isPublished() ? 'lime' : 'zinc'" inset="top bottom">
                                    {{ $post->isPublished() ? __('Live') : __('Draft') }}
                                </flux:badge>
                            </flux:table.cell>

                            <flux:table.cell class="whitespace-nowrap">
                                {{ $post->published_at?->format('j M Y') ?? '—' }}
                            </flux:table.cell>

                            <flux:table.cell class="whitespace-nowrap">{{ $post->reading_minutes }} min</flux:table.cell>

                            <flux:table.cell align="end">
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" :inset="true" />

                                    <flux:menu>
                                        <flux:menu.item icon="pencil-square" :href="route('admin.posts.edit', $post)" wire:navigate>
                                            {{ __('Edit') }}
                                        </flux:menu.item>

                                        <flux:menu.item icon="eye" :href="route('post', $post)" target="_blank">
                                            {{ __('View') }}
                                        </flux:menu.item>

                                        <flux:menu.item
                                            :icon="$post->isPublished() ? 'eye-slash' : 'paper-airplane'"
                                            wire:click="togglePublished({{ $post->id }})"
                                        >
                                            {{ $post->isPublished() ? __('Unpublish') : __('Publish') }}
                                        </flux:menu.item>

                                        <flux:menu.separator />

                                        <flux:menu.item
                                            icon="trash"
                                            variant="danger"
                                            wire:click="delete({{ $post->id }})"
                                            wire:confirm="{{ __('Delete this post? This cannot be undone.') }}"
                                        >
                                            {{ __('Delete') }}
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </x-ui.tile>
    @else
        <x-ui.tile class="flex flex-col items-start gap-5">
            <x-ui.eyebrow>{{ __('Nothing here yet') }}</x-ui.eyebrow>

            <p class="max-w-[520px] text-[1.0625rem] leading-relaxed">
                {{ $search !== '' || $status !== 'all'
                    ? __('No posts match that filter.')
                    : __('Your writing page is empty. Write the first post and it goes live on the site.') }}
            </p>

            <x-ui.pill :href="route('admin.posts.create')" variant="primary" size="md" wire:navigate>
                {{ __('New post') }}
            </x-ui.pill>
        </x-ui.tile>
    @endif
</section>
