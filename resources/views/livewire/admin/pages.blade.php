@php
    // Repeater rows share one shape, so the chrome is defined once here.
    $rowClasses = 'flex items-end gap-2';
@endphp

<section class="w-full">
    <x-ui.page-header :eyebrow="__('Site')" size="item">
        {{ __('Pages') }}

        <x-slot:description>
            {{ __('Everything on the public site that is not a post or a project.') }}
        </x-slot:description>

        <x-slot:actions>
            <x-ui.pill :href="route('home')" target="_blank">{{ __('Preview') }}</x-ui.pill>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="save">
        {{-- tab.group is what connects the tabs to the panels; without it every
             panel renders hidden. --}}
        <flux:tab.group>
            <flux:tabs wire:model="tab" variant="segmented">
                <flux:tab name="hero" icon="home">{{ __('Hero') }}</flux:tab>
                <flux:tab name="about" icon="user">{{ __('About') }}</flux:tab>
                <flux:tab name="contact" icon="envelope">{{ __('Contact') }}</flux:tab>
                <flux:tab name="footer" icon="bars-3-bottom-left">{{ __('Footer') }}</flux:tab>
            </flux:tabs>

            {{-- Hero --}}
            <flux:tab.panel name="hero" :selected="$tab === 'hero'">
                <x-ui.bento class="mt-6">
                    <x-ui.tile class="flex flex-[2_1_480px] flex-col gap-6">
                        <x-ui.eyebrow>{{ __('Headline') }}</x-ui.eyebrow>

                        <flux:input wire:model="text.hero.headline" :label="__('Main line')" />

                        <flux:input
                            wire:model="text.hero.accent"
                            :label="__('Script phrase')"
                            :description="__('Set in Pinyon Script at the end of the headline.')"
                        />

                        <flux:textarea wire:model="text.hero.intro" :label="__('Intro paragraph')" rows="3" />
                    </x-ui.tile>

                    <x-ui.tile class="flex flex-[1_1_300px] flex-col gap-6">
                        <x-ui.eyebrow>{{ __('Label above the headline') }}</x-ui.eyebrow>

                        <flux:input wire:model="text.profile.role" :label="__('Role')" />
                        <flux:input wire:model="text.profile.location" :label="__('Location')" />
                    </x-ui.tile>

                    <x-ui.tile class="flex flex-[1_1_100%] flex-col gap-4">
                        <div class="flex items-center justify-between gap-4">
                            <x-ui.eyebrow>{{ __('Tools strip') }}</x-ui.eyebrow>
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addTool">{{ __('Add') }}</flux:button>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @foreach ($tools as $index => $tool)
                                <div wire:key="tool-{{ $index }}" class="{{ $rowClasses }}">
                                    <flux:input wire:model="tools.{{ $index }}" class="w-40" />
                                    <flux:button size="sm" variant="ghost" icon="x-mark" wire:click="removeTool({{ $index }})" :aria-label="__('Remove')" />
                                </div>
                            @endforeach
                        </div>
                    </x-ui.tile>
                </x-ui.bento>
            </flux:tab.panel>

            {{-- About --}}
            <flux:tab.panel name="about" :selected="$tab === 'about'">
                <x-ui.bento class="mt-6">
                    <x-ui.tile class="flex flex-[2_1_480px] flex-col gap-4">
                        <div class="flex items-center justify-between gap-4">
                            <x-ui.eyebrow>{{ __('Paragraphs') }}</x-ui.eyebrow>
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addParagraph">{{ __('Add') }}</flux:button>
                        </div>

                        @foreach ($about as $index => $paragraph)
                            <div wire:key="para-{{ $index }}" class="{{ $rowClasses }}">
                                <flux:textarea wire:model="about.{{ $index }}" rows="3" class="flex-1" />
                                <flux:button size="sm" variant="ghost" icon="x-mark" wire:click="removeParagraph({{ $index }})" :aria-label="__('Remove')" />
                            </div>
                        @endforeach
                    </x-ui.tile>

                    <x-ui.tile class="flex flex-[1_1_300px] flex-col gap-6">
                        <x-ui.eyebrow>{{ __('Tiles') }}</x-ui.eyebrow>

                        <flux:input wire:model="text.profile.now_building" :label="__('Now building')" />
                        <flux:input wire:model="text.profile.open_to" :label="__('Open to')" />
                        <flux:input wire:model="text.profile.timezone" :label="__('Timezone')" />
                    </x-ui.tile>

                    <x-ui.tile class="flex flex-[1_1_100%] flex-col gap-5">
                        <x-ui.eyebrow>{{ __('Portrait and CV') }}</x-ui.eyebrow>

                        <div class="flex flex-wrap items-start gap-6">
                            @if ($photo)
                                <span class="inline-flex size-24 shrink-0 items-center justify-center overflow-hidden rounded-full border border-line">
                                    <img src="{{ $photo->temporaryUrl() }}" alt="" class="size-full object-cover">
                                </span>
                            @elseif ($this->photoUrl())
                                <span class="inline-flex size-24 shrink-0 items-center justify-center overflow-hidden rounded-full border border-line">
                                    <img src="{{ $this->photoUrl() }}" alt="" class="size-full object-cover">
                                </span>
                            @endif

                            <div class="flex flex-1 flex-col gap-3">
                                <flux:input
                                    type="file"
                                    wire:model="photo"
                                    accept="image/jpeg,image/png,image/webp"
                                    :label="__('Your photo')"
                                    :description="__('Shown at the top of the About section. Square images work best, up to 4MB.')"
                                />

                                <flux:error name="photo" />

                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($photo)
                                        <flux:button size="sm" variant="primary" wire:click="savePhoto">{{ __('Save photo') }}</flux:button>
                                        <flux:button size="sm" variant="ghost" wire:click="$set('photo', null)">{{ __('Cancel') }}</flux:button>
                                    @elseif ($this->photoUrl())
                                        <flux:button size="sm" variant="ghost" wire:click="removePhoto" wire:confirm="{{ __('Remove the photo?') }}">
                                            {{ __('Remove photo') }}
                                        </flux:button>
                                    @endif

                                    <flux:text class="text-sm" wire:loading wire:target="photo">{{ __('Uploading…') }}</flux:text>
                                </div>
                            </div>
                        </div>

                        <flux:separator variant="subtle" />

                        <flux:input
                            wire:model="text.about.cv_url"
                            :label="__('CV link')"
                            type="url"
                            placeholder="https://drive.google.com/file/d/…"
                            :description="__('Shown as a View CV button. Google Drive handles who can open it — anyone without access gets Drive\'s own request-access screen. Leave blank to hide the button.')"
                        />
                    </x-ui.tile>

                    <x-ui.tile class="flex flex-[1_1_100%] flex-col gap-4">
                        <div class="flex items-center justify-between gap-4">
                            <x-ui.eyebrow>{{ __('Stack chips') }}</x-ui.eyebrow>
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addStack">{{ __('Add') }}</flux:button>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @foreach ($stack as $index => $item)
                                <div wire:key="stack-{{ $index }}" class="{{ $rowClasses }}">
                                    <flux:input wire:model="stack.{{ $index }}" class="w-40" />
                                    <flux:button size="sm" variant="ghost" icon="x-mark" wire:click="removeStack({{ $index }})" :aria-label="__('Remove')" />
                                </div>
                            @endforeach
                        </div>
                    </x-ui.tile>
                </x-ui.bento>
            </flux:tab.panel>

            {{-- Contact --}}
            <flux:tab.panel name="contact" :selected="$tab === 'contact'">
                <x-ui.bento class="mt-6">
                    <x-ui.tile class="flex flex-[2_1_480px] flex-col gap-6">
                        <x-ui.eyebrow>{{ __('Headline') }}</x-ui.eyebrow>

                        <flux:input wire:model="text.contact.headline" :label="__('Main line')" />
                        <flux:input wire:model="text.contact.accent" :label="__('Script phrase')" />
                        <flux:input wire:model="text.profile.email" :label="__('Email')" type="email" />
                    </x-ui.tile>

                    <x-ui.tile class="flex flex-[1_1_320px] flex-col gap-4">
                        <div class="flex items-center justify-between gap-4">
                            <x-ui.eyebrow>{{ __('Social links') }}</x-ui.eyebrow>
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addSocial">{{ __('Add') }}</flux:button>
                        </div>

                        <p class="text-sm leading-relaxed text-muted">
                            {{ __('Shown as pills under the contact headline and in the footer.') }}
                        </p>

                        @foreach ($socials as $index => $social)
                            <div wire:key="social-{{ $index }}" class="{{ $rowClasses }}">
                                <flux:input wire:model="socials.{{ $index }}.label" :placeholder="__('GitHub')" class="w-32" />
                                <flux:input wire:model="socials.{{ $index }}.url" placeholder="https://" class="flex-1" />
                                <flux:button size="sm" variant="ghost" icon="x-mark" wire:click="removeSocial({{ $index }})" :aria-label="__('Remove')" />
                            </div>
                        @endforeach
                    </x-ui.tile>
                </x-ui.bento>
            </flux:tab.panel>

            {{-- Footer --}}
            <flux:tab.panel name="footer" :selected="$tab === 'footer'">
                <x-ui.bento class="mt-6">
                    <x-ui.tile class="flex flex-[1_1_480px] flex-col gap-6">
                        <x-ui.eyebrow>{{ __('Footer') }}</x-ui.eyebrow>

                        <flux:input
                            wire:model="text.profile.tagline"
                            :label="__('Tagline')"
                            :description="__('One line beside the logo, also used as the page description.')"
                        />

                        <flux:input
                            wire:model="text.profile.name"
                            :label="__('Copyright name')"
                            :description="__('Shown as © :year :name.', ['year' => now()->year, 'name' => data_get($text, 'profile.name') ?: '—'])"
                        />
                    </x-ui.tile>
                </x-ui.bento>
            </flux:tab.panel>
        </flux:tab.group>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <flux:button variant="primary" type="submit">{{ __('Save changes') }}</flux:button>
            <flux:text class="text-sm">{{ __('Saving updates the live site immediately.') }}</flux:text>
        </div>
    </form>
</section>
