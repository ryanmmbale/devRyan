<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs($this->user = User::factory()->create());
});

test('a photo can be uploaded', function () {
    Livewire::test(App\Livewire\Settings\Profile::class)
        ->set('avatar', UploadedFile::fake()->image('me.jpg'))
        ->call('saveAvatar')
        ->assertHasNoErrors();

    expect($this->user->refresh()->avatar_path)->not->toBeNull();
    Storage::disk('public')->assertExists($this->user->avatar_path);
});

test('replacing a photo deletes the one it supersedes', function () {
    Livewire::test(App\Livewire\Settings\Profile::class)
        ->set('avatar', UploadedFile::fake()->image('first.jpg'))
        ->call('saveAvatar');

    $first = $this->user->refresh()->avatar_path;

    Livewire::test(App\Livewire\Settings\Profile::class)
        ->set('avatar', UploadedFile::fake()->image('second.jpg'))
        ->call('saveAvatar');

    expect($this->user->refresh()->avatar_path)->not->toBe($first);
    Storage::disk('public')->assertMissing($first);
});

test('removing a photo falls back to initials', function () {
    Livewire::test(App\Livewire\Settings\Profile::class)
        ->set('avatar', UploadedFile::fake()->image('me.jpg'))
        ->call('saveAvatar')
        ->call('removeAvatar');

    expect($this->user->refresh()->avatarUrl())->toBeNull();
});

test('it rejects files that are not images', function () {
    Livewire::test(App\Livewire\Settings\Profile::class)
        ->set('avatar', UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf'))
        ->call('saveAvatar')
        ->assertHasErrors('avatar');

    expect($this->user->refresh()->avatar_path)->toBeNull();
});

test('it rejects images over 2MB', function () {
    Livewire::test(App\Livewire\Settings\Profile::class)
        ->set('avatar', UploadedFile::fake()->image('huge.jpg')->size(3000))
        ->call('saveAvatar')
        ->assertHasErrors('avatar');
});
