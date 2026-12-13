<section class="w-full">
    <x-ui.page-header :eyebrow="__('Content')" size="item">
        {{ __('Work') }}

        <x-slot:description>
            {{ __('The order here is the order on the site — 01, 02, 03.') }}
        </x-slot:description>

        <x-slot:actions>
            <x-ui.pill :href="route('admin.projects.create')" variant="primary" size="md" wire:navigate>
                {{ __('New project') }}
            </x-ui.pill>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($this->projects->isNotEmpty())
        <x-ui.tile class="p-0! sm:p-0!">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column class="w-20">{{ __('Order') }}</flux:table.column>
                    <flux:table.column>{{ __('Project') }}</flux:table.column>
                    <flux:table.column>{{ __('Stack') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column />
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($this->projects as $index => $project)
                        <flux:table.row :key="$project->id">
                            <flux:table.cell>
                                <div class="flex items-center gap-1">
                                    <span class="w-6 font-label text-sm font-semibold tabular-nums text-muted">
                                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <flux:button
                                        size="xs"
                                        variant="ghost"
                                        icon="chevron-up"
                                        :disabled="$loop->first"
                                        wire:click="move({{ $project->id }}, 'up')"
                                        :aria-label="__('Move up')"
                                    />

                                    <flux:button
                                        size="xs"
                                        variant="ghost"
                                        icon="chevron-down"
                                        :disabled="$loop->last"
                                        wire:click="move({{ $project->id }}, 'down')"
                                        :aria-label="__('Move down')"
                                    />
                                </div>
                            </flux:table.cell>

                            <flux:table.cell>
                                <a href="{{ route('admin.projects.edit', $project) }}" wire:navigate class="font-medium text-ink hover:underline">
                                    {{ $project->name }}
                                </a>

                                @if (filled($project->summary))
                                    <p class="mt-0.5 max-w-[420px] truncate text-sm text-muted">{{ $project->summary }}</p>
                                @endif
                            </flux:table.cell>

                            <flux:table.cell class="whitespace-nowrap font-label text-sm">{{ $project->stack ?: '—' }}</flux:table.cell>

                            <flux:table.cell>
                                <flux:badge size="sm" :color="$project->isPublished() ? 'lime' : 'zinc'" inset="top bottom">
                                    {{ $project->isPublished() ? __('Live') : __('Hidden') }}
                                </flux:badge>
                            </flux:table.cell>

                            <flux:table.cell align="end">
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" :inset="true" />

                                    <flux:menu>
                                        <flux:menu.item icon="pencil-square" :href="route('admin.projects.edit', $project)" wire:navigate>
                                            {{ __('Edit') }}
                                        </flux:menu.item>

                                        <flux:menu.item
                                            :icon="$project->isPublished() ? 'eye-slash' : 'eye'"
                                            wire:click="togglePublished({{ $project->id }})"
                                        >
                                            {{ $project->isPublished() ? __('Hide') : __('Show') }}
                                        </flux:menu.item>

                                        <flux:menu.separator />

                                        <flux:menu.item
                                            icon="trash"
                                            variant="danger"
                                            wire:click="delete({{ $project->id }})"
                                            wire:confirm="{{ __('Delete this project? This cannot be undone.') }}"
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
                {{ __('Your work page is empty. Add the first project and it appears in the numbered list on the site.') }}
            </p>

            <x-ui.pill :href="route('admin.projects.create')" variant="primary" size="md" wire:navigate>
                {{ __('New project') }}
            </x-ui.pill>
        </x-ui.tile>
    @endif
</section>
