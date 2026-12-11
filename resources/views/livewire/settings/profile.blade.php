<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your photo, name and email address')">
        <div class="flex flex-col gap-8">
            {{-- Photo --}}
            <div class="flex flex-col gap-4">
                <x-ui.eyebrow>{{ __('Photo') }}</x-ui.eyebrow>

                <div class="flex flex-wrap items-center gap-5">
                    @if ($avatar)
                        <span class="inline-flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full border border-line">
                            <img src="{{ $avatar->temporaryUrl() }}" alt="" class="size-full object-cover">
                        </span>
                    @else
                        <x-ui.avatar size="md" />
                    @endif

                    <div class="flex flex-1 flex-col gap-2">
                        <flux:input
                            type="file"
                            wire:model="avatar"
                            accept="image/jpeg,image/png,image/webp"
                            :label="__('Upload a photo')"
                            :description="__('JPG, PNG or WebP, up to 2MB. Square images work best.')"
                        />

                        <flux:error name="avatar" />

                        <div class="flex flex-wrap items-center gap-2" wire:loading.class="opacity-60">
                            @if ($avatar)
                                <flux:button size="sm" variant="primary" wire:click="saveAvatar">{{ __('Save photo') }}</flux:button>
                                <flux:button size="sm" variant="ghost" wire:click="$set('avatar', null)">{{ __('Cancel') }}</flux:button>
                            @elseif (auth()->user()->avatarUrl())
                                <flux:button
                                    size="sm"
                                    variant="ghost"
                                    wire:click="removeAvatar"
                                    wire:confirm="{{ __('Remove your photo? You will go back to initials.') }}"
                                >{{ __('Remove photo') }}</flux:button>
                            @endif

                            <flux:text class="text-sm" wire:loading wire:target="avatar">{{ __('Uploading…') }}</flux:text>
                        </div>
                    </div>
                </div>
            </div>

            <flux:separator variant="subtle" />

            {{-- Details --}}
            <form wire:submit="updateProfileInformation" class="flex w-full flex-col gap-6">
                <x-ui.eyebrow>{{ __('Details') }}</x-ui.eyebrow>

                <flux:input wire:model="name" :label="__('Name')" type="text" required autocomplete="name" />

                <div>
                    <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                    @if ($this->hasUnverifiedEmail)
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="cursor-pointer text-sm" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
                </div>
            </form>

            @if ($this->showDeleteUser)
                <flux:separator variant="subtle" />

                <livewire:settings.delete-user-form />
            @endif
        </div>
    </x-settings.layout>
</section>
