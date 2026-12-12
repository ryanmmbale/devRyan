<section class="w-full">
    <x-ui.page-header :eyebrow="$project ? __('Editing') : __('New project')" size="item">
        {{ $project?->name ?: __('Untitled') }}

        <x-slot:actions>
            <x-ui.pill :href="route('admin.projects')" wire:navigate>{{ __('Back') }}</x-ui.pill>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="save" class="flex flex-wrap items-start gap-4">
        <x-ui.tile class="flex flex-[2_1_480px] flex-col gap-6">
            <flux:input wire:model="name" :label="__('Name')" required autofocus />

            <flux:textarea
                wire:model="summary"
                :label="__('One line')"
                :description="__('What it does, in a sentence. Shown under the name in the list.')"
                rows="2"
            />

            <flux:input
                wire:model="stack"
                :label="__('Stack')"
                :description="__('Shown on the right of the row, e.g. Laravel · MySQL.')"
                placeholder="Laravel · MySQL"
            />

            <flux:input
                wire:model="url"
                :label="__('Link')"
                type="url"
                :description="__('Optional. Left blank, the row is not clickable.')"
                placeholder="https://"
            />
        </x-ui.tile>

        <x-ui.tile class="flex flex-[1_1_260px] flex-col gap-6">
            <x-ui.eyebrow>{{ __('Visibility') }}</x-ui.eyebrow>

            <flux:switch
                wire:model="published"
                :label="__('Show on the site')"
                :description="__('Off keeps it out of the list entirely.')"
            />

            @if ($project)
                <flux:separator variant="subtle" />

                <div class="flex flex-col gap-1">
                    <x-ui.eyebrow>{{ __('Position') }}</x-ui.eyebrow>
                    <p class="font-label text-sm text-muted">{{ __('Reorder from the list') }}</p>
                </div>
            @endif

            <flux:separator variant="subtle" />

            <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
        </x-ui.tile>
    </form>
</section>
