<?php

use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;

test('the home page renders the hero from settings', function () {
    Setting::put('hero.headline', 'Laravel platforms. Flutter apps.');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Laravel platforms. Flutter apps.')
        ->assertSee('data-splash-host', escape: false);
});

test('the site renders with nothing configured at all', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('projects'))->assertOk();
    $this->get(route('writing'))->assertOk();
});

test('the work page lists published projects in order', function () {
    Project::factory()->create(['name' => 'Second', 'position' => 2]);
    Project::factory()->create(['name' => 'First', 'position' => 1]);
    Project::factory()->hidden()->create(['name' => 'Hidden', 'position' => 3]);

    $response = $this->get(route('projects'))->assertOk();

    $response->assertSeeInOrder(['First', 'Second'])
        ->assertDontSee('Hidden');
});

test('the writing page lists published posts and hides drafts', function () {
    Post::factory()->create(['title' => 'Published thoughts']);
    Post::factory()->draft()->create(['title' => 'Unfinished thoughts']);

    $this->get(route('writing'))
        ->assertOk()
        ->assertSee('Published thoughts')
        ->assertDontSee('Unfinished thoughts');
});

test('a published post is readable and a draft is not', function () {
    $post = Post::factory()->create(['title' => 'Readable']);
    $draft = Post::factory()->draft()->create(['title' => 'Hidden']);

    $this->get(route('post', $post))->assertOk()->assertSee('Readable');
    $this->get(route('post', $draft))->assertNotFound();
});

test('a signed-in admin can preview a draft', function () {
    $draft = Post::factory()->draft()->create(['title' => 'Work in progress']);

    $this->actingAs(User::factory()->create())
        ->get(route('post', $draft))
        ->assertOk()
        ->assertSee('Work in progress');
});
